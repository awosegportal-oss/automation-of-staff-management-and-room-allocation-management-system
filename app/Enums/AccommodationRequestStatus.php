<?php

namespace App\Enums;

enum AccommodationRequestStatus: string
{
    case PendingApproval = 'pending_approval';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case AwaitingCheckIn = 'awaiting_check_in';
    case CheckedIn = 'checked_in';
    case CheckedOut = 'checked_out';

    public function label(): string
    {
        return match ($this) {
            self::PendingApproval => 'Pending Approval',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
            self::AwaitingCheckIn => 'Awaiting Check-in',
            self::CheckedIn => 'Checked-in',
            self::CheckedOut => 'Checked-out',
        };
    }

    public static function activeRoomStatuses(): array
    {
        return [self::Approved, self::AwaitingCheckIn, self::CheckedIn];
    }
}
