<?php

namespace App\Models;

use App\Enums\AccommodationRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccommodationRequest extends Model
{
    protected $fillable = [
        'user_id',
        'accommodation_category_id',
        'house_id',
        'room_id',
        'preferred_location',
        'number_of_days',
        'purpose_of_visit',
        'check_in_date',
        'check_out_date',
        'preferred_room_number',
        'status',
        'admin_notes',
        'rejection_reason',
        'approved_by',
        'approved_at',
        'checked_in_at',
        'checked_out_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => AccommodationRequestStatus::class,
            'number_of_days' => 'integer',
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'approved_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AccommodationCategory::class, 'accommodation_category_id');
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
