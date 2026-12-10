<?php

namespace App\Services;

use App\Enums\AccommodationRequestStatus;
use App\Enums\RoomStatus;
use App\Models\AccommodationRequest;
use App\Models\Room;
use App\Models\User;
use App\Notifications\AccommodationRequestStatusNotification;
use Illuminate\Database\DatabaseManager;
use Illuminate\Validation\ValidationException;

class AccommodationAllocationService
{
    public function __construct(
        private readonly DatabaseManager $database,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function submit(User $user, array $data): AccommodationRequest
    {
        return $this->database->transaction(function () use ($user, $data) {
            $roomId = $data['room_id'] ?? null;
            $room = $roomId ? Room::find($roomId) : null;

            $request = $user->accommodationRequests()->create([
                'accommodation_category_id' => $data['accommodation_category_id'],
                'preferred_location' => $data['preferred_location'],
                'number_of_days' => $data['number_of_days'],
                'purpose_of_visit' => $data['purpose_of_visit'],
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'house_id' => $room?->house_id,
                'room_id' => $room?->id,
                'status' => AccommodationRequestStatus::PendingApproval,
            ]);

            $this->auditLogService->record('accommodation_request_submitted', $user, $request);

            return $request;
        });
    }

    public function approve(AccommodationRequest $request, Room $room, User $admin, ?string $note = null): AccommodationRequest
    {
        return $this->database->transaction(function () use ($request, $room, $admin, $note) {
            $this->ensureRoomCanBeAllocated($request, $room);

            $request->forceFill([
                'house_id' => $room->house_id,
                'room_id' => $room->id,
                'status' => AccommodationRequestStatus::Approved,
                'admin_notes' => $note,
                'rejection_reason' => null,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ])->save();

            $this->syncRoomStatus($room->fresh());

            $request->user->notify(new AccommodationRequestStatusNotification(
                $request->fresh(),
                'Your accommodation request has been approved.'
            ));

            $this->auditLogService->record('accommodation_request_approved', $admin, $request, [
                'room_id' => $room->id,
            ]);

            return $request->fresh(['user', 'room.house', 'category']);
        });
    }

    public function reject(AccommodationRequest $request, User $admin, string $reason): AccommodationRequest
    {
        return $this->database->transaction(function () use ($request, $admin, $reason) {
            $room = $request->room;

            $request->forceFill([
                'status' => AccommodationRequestStatus::Rejected,
                'rejection_reason' => $reason,
                'admin_notes' => null,
                'room_id' => null,
                'house_id' => null,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ])->save();

            if ($room !== null) {
                $this->syncRoomStatus($room);
            }

            $request->user->notify(new AccommodationRequestStatusNotification(
                $request->fresh(),
                'Your accommodation request has been rejected.'
            ));

            $this->auditLogService->record('accommodation_request_rejected', $admin, $request, [
                'reason' => $reason,
            ]);

            return $request->fresh(['user', 'room.house', 'category']);
        });
    }

    public function updateStatus(AccommodationRequest $request, AccommodationRequestStatus $status, User $admin, ?string $note = null): AccommodationRequest
    {
        return $this->database->transaction(function () use ($request, $status, $admin, $note) {
            $attributes = ['status' => $status, 'admin_notes' => $note ?: $request->admin_notes];

            if ($status === AccommodationRequestStatus::AwaitingCheckIn && $request->room_id === null) {
                throw ValidationException::withMessages([
                    'room_id' => 'Allocate a room before moving to awaiting check-in.',
                ]);
            }

            if ($status === AccommodationRequestStatus::CheckedIn) {
                $attributes['checked_in_at'] = now();
            }

            if ($status === AccommodationRequestStatus::CheckedOut) {
                $attributes['checked_out_at'] = now();
            }

            $request->forceFill($attributes)->save();

            if ($request->room !== null) {
                $this->syncRoomStatus($request->room);
            }

            $request->user->notify(new AccommodationRequestStatusNotification(
                $request->fresh(),
                'Your accommodation request status has been updated.'
            ));

            $this->auditLogService->record('accommodation_request_status_updated', $admin, $request, [
                'status' => $status->value,
            ]);

            return $request->fresh(['user', 'room.house', 'category']);
        });
    }

    public function availableRooms(AccommodationRequest $request)
    {
        return Room::query()
            ->with('house.category')
            ->where('status', '!=', RoomStatus::UnderMaintenance)
            ->whereHas('house', function ($query) use ($request) {
                $query->where('location', $request->preferred_location);
                if ($request->accommodation_category_id !== null) {
                    $query->where('accommodation_category_id', $request->accommodation_category_id);
                }
            })
            ->get()
            ->filter(fn(Room $room) => $this->roomIsAvailable($request, $room))
            ->values();
    }

    private function ensureRoomCanBeAllocated(AccommodationRequest $request, Room $room): void
    {
        if (! $this->roomIsAvailable($request, $room)) {
            throw ValidationException::withMessages([
                'room_id' => 'The selected room is not available for the requested dates.',
            ]);
        }
    }

    private function roomIsAvailable(AccommodationRequest $request, Room $room): bool
    {
        if ($room->status === RoomStatus::UnderMaintenance) {
            return false;
        }

        $activeStatuses = array_map(
            static fn(AccommodationRequestStatus $s) => $s->value,
            AccommodationRequestStatus::activeRoomStatuses(),
        );

        return ! AccommodationRequest::query()
            ->where('room_id', $room->id)
            ->whereIn('status', $activeStatuses)
            ->where('id', '!=', $request->id)
            ->whereDate('check_in_date', '<=', $request->check_out_date)
            ->whereDate('check_out_date', '>=', $request->check_in_date)
            ->exists();
    }

    public function syncRoomStatus(Room $room): void
    {
        if ($room->status === RoomStatus::UnderMaintenance) {
            return;
        }

        $activeStatuses = array_map(
            static fn(AccommodationRequestStatus $s) => $s->value,
            AccommodationRequestStatus::activeRoomStatuses(),
        );

        $hasActiveAllocation = AccommodationRequest::query()
            ->where('room_id', $room->id)
            ->whereIn('status', $activeStatuses)
            ->exists();

        $room->update([
            'status' => $hasActiveAllocation ? RoomStatus::Occupied : RoomStatus::Vacant,
        ]);
    }
}
