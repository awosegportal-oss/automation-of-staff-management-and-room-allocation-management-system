<?php

namespace App\Services;

use App\Models\AccommodationRequest;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\Room;

class ReportService
{
    public function build(string $type): array
    {
        return match ($type) {
            'accommodation_requests' => $this->accommodationRequests(),
            'approved_rejected_requests' => $this->approvedRejectedRequests(),
            'room_occupancy' => $this->roomOccupancy(),
            'staff_accommodation_history' => $this->staffAccommodationHistory(),
            'complaint_resolution' => $this->complaintResolution(),
            'audit_trail' => $this->auditTrail(),
            default => abort(404),
        };
    }

    public function definitions(): array
    {
        return [
            'accommodation_requests' => 'Accommodation Requests Report',
            'approved_rejected_requests' => 'Approved and Rejected Requests Report',
            'room_occupancy' => 'Room Occupancy Report',
            'staff_accommodation_history' => 'Staff Accommodation History Report',
            'complaint_resolution' => 'Complaint Resolution Report',
            'audit_trail' => 'Audit Trail Report',
        ];
    }

    private function accommodationRequests(): array
    {
        $rows = AccommodationRequest::query()->with(['user', 'category', 'room.house'])->latest()->get();

        return [
            'title' => 'Accommodation Requests Report',
            'headings' => ['Staff Name', 'Staff ID', 'Category', 'Location', 'Room', 'Status', 'Check-in', 'Check-out'],
            'rows' => $rows->map(fn (AccommodationRequest $r) => [
                $r->user->name, $r->user->staff_id, $r->category?->name,
                $r->preferred_location, $r->room?->full_name, $r->status->label(),
                $r->check_in_date->format('Y-m-d'), $r->check_out_date->format('Y-m-d'),
            ]),
        ];
    }

    private function approvedRejectedRequests(): array
    {
        $rows = AccommodationRequest::query()->with(['user', 'room.house'])
            ->whereIn('status', ['approved', 'rejected', 'awaiting_check_in', 'checked_in', 'checked_out'])
            ->latest()->get();

        return [
            'title' => 'Approved and Rejected Requests Report',
            'headings' => ['Staff Name', 'Staff ID', 'Status', 'Room', 'Approval Date', 'Rejection Reason'],
            'rows' => $rows->map(fn (AccommodationRequest $r) => [
                $r->user->name, $r->user->staff_id, $r->status->label(),
                $r->room?->full_name, optional($r->approved_at)?->format('Y-m-d H:i'), $r->rejection_reason,
            ]),
        ];
    }

    private function roomOccupancy(): array
    {
        $rows = Room::query()->with('house.category')->orderBy('number')->get();

        return [
            'title' => 'Room Occupancy Report',
            'headings' => ['Location', 'House', 'Category', 'Room', 'Capacity', 'Status'],
            'rows' => $rows->map(fn (Room $r) => [
                $r->house->location, $r->house->name, $r->house->category?->name,
                $r->number, $r->capacity, $r->status->label(),
            ]),
        ];
    }

    private function staffAccommodationHistory(): array
    {
        $rows = AccommodationRequest::query()->with(['user', 'room.house'])->latest()->get();

        return [
            'title' => 'Staff Accommodation History Report',
            'headings' => ['Staff Name', 'Staff ID', 'Location', 'Room', 'Purpose', 'Status', 'Checked-in At', 'Checked-out At'],
            'rows' => $rows->map(fn (AccommodationRequest $r) => [
                $r->user->name, $r->user->staff_id, $r->preferred_location, $r->room?->full_name,
                $r->purpose_of_visit, $r->status->label(),
                optional($r->checked_in_at)?->format('Y-m-d H:i'), optional($r->checked_out_at)?->format('Y-m-d H:i'),
            ]),
        ];
    }

    private function complaintResolution(): array
    {
        $rows = Complaint::query()->with('user')->latest()->get();

        return [
            'title' => 'Complaint Resolution Report',
            'headings' => ['Staff Name', 'Location', 'Category', 'Priority', 'Status', 'Resolved At'],
            'rows' => $rows->map(fn (Complaint $c) => [
                $c->user->name, $c->location, $c->category, $c->priority->label(),
                $c->status->label(), optional($c->resolved_at)?->format('Y-m-d H:i'),
            ]),
        ];
    }

    private function auditTrail(): array
    {
        $rows = AuditLog::query()->with('user')->latest()->get();

        return [
            'title' => 'Audit Trail Report',
            'headings' => ['User', 'Role', 'Action', 'Date and Time'],
            'rows' => $rows->map(fn (AuditLog $l) => [
                $l->user?->name ?? 'System', $l->user?->role?->label(),
                $l->action, $l->created_at->format('Y-m-d H:i:s'),
            ]),
        ];
    }
}
