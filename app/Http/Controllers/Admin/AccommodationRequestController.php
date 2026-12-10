<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccommodationRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAccommodationRequestStatusRequest;
use App\Models\AccommodationRequest;
use App\Models\House;
use App\Models\Room;
use App\Services\AccommodationAllocationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AccommodationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = AccommodationRequest::with(['user', 'category', 'room.house'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('staff_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('location')) {
            $query->where('preferred_location', $request->input('location'));
        }

        return view('admin.requests.index', [
            'requests' => $query->paginate(20)->withQueryString(),
            'statuses' => AccommodationRequestStatus::cases(),
            'locations' => config('sams.locations'),
        ]);
    }

    public function show(AccommodationRequest $request): View
    {
        return view('admin.requests.show', [
            'accommodationRequest' => $request->load(['user', 'category', 'room.house', 'approver']),
            'availableRooms' => app(AccommodationAllocationService::class)->availableRooms($request),
            'houses' => House::with('rooms')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function updateStatus(
        UpdateAccommodationRequestStatusRequest $httpRequest,
        AccommodationRequest $request,
        AccommodationAllocationService $service,
    ): RedirectResponse {
        $status = AccommodationRequestStatus::from($httpRequest->input('status'));

        if ($status === AccommodationRequestStatus::Approved) {
            $room = Room::findOrFail($httpRequest->input('room_id'));
            $service->approve($request, $room, $httpRequest->user(), $httpRequest->input('admin_notes'));
        } elseif ($status === AccommodationRequestStatus::Rejected) {
            $service->reject($request, $httpRequest->user(), $httpRequest->input('rejection_reason'));
        } else {
            $service->updateStatus($request, $status, $httpRequest->user(), $httpRequest->input('admin_notes'));
        }

        return redirect()->route('admin.requests.index')->with('status', 'Request status updated successfully.');
    }

    public function changeRoom(Request $httpRequest, AccommodationRequest $request): RedirectResponse
    {
        Gate::allowIf($httpRequest->user()?->isAdmin());

        $validated = $httpRequest->validate([
            'room_id' => ['nullable', 'exists:rooms,id'],
        ]);

        $roomId = $validated['room_id'] ?? null;
        $room = $roomId ? Room::find($roomId) : null;

        $request->forceFill([
            'house_id' => $room?->house_id,
            'room_id' => $room?->id,
        ])->save();

        // Sync room status for old and new rooms
        if ($request->room_id !== $roomId && $request->room_id !== null) {
            $oldRoom = Room::find($request->room_id);
            if ($oldRoom) {
                app(AccommodationAllocationService::class)->syncRoomStatus($oldRoom);
            }
        }
        if ($room) {
            app(AccommodationAllocationService::class)->syncRoomStatus($room);
        }

        app(\App\Services\AuditLogService::class)->record(
            'accommodation_request_room_changed',
            $httpRequest->user(),
            $request,
            ['room_id' => $room?->id]
        );

        return redirect()->route('admin.requests.show', $request)
            ->with('status', 'Room allocation updated successfully.');
    }
}
