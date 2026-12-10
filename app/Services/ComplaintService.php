<?php

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\ComplaintStatusUpdatedNotification;
use Illuminate\Database\DatabaseManager;

class ComplaintService
{
    public function __construct(
        private readonly DatabaseManager $database,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function update(Complaint $complaint, array $data, User $admin): Complaint
    {
        return $this->database->transaction(function () use ($complaint, $data, $admin) {
            $status = ComplaintStatus::from($data['status']);

            $complaint->fill([
                'status' => $status,
                'resolution' => $data['resolution'] ?? $complaint->resolution,
                'resolved_by' => in_array($status, [ComplaintStatus::Resolved, ComplaintStatus::Closed], true) ? $admin->id : null,
                'resolved_at' => in_array($status, [ComplaintStatus::Resolved, ComplaintStatus::Closed], true) ? now() : null,
            ])->save();

            $complaint->user->notify(new ComplaintStatusUpdatedNotification($complaint->fresh()));

            $this->auditLogService->record('complaint_status_updated', $admin, $complaint, [
                'status' => $status->value,
            ]);

            return $complaint->fresh(['user']);
        });
    }
}
