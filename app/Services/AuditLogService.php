<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AuditLogService
{
    public function record(string $action, ?Authenticatable $actor = null, ?Model $auditable = null, array $metadata = []): void
    {
        AuditLog::create([
            'user_id' => $actor?->getAuthIdentifier(),
            'action' => $action,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'metadata' => $metadata,
        ]);
    }
}
