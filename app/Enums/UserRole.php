<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case SubAdmin = 'sub_admin';
    case Staff = 'staff';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::SubAdmin => 'Sub Admin',
            self::Staff => 'Staff',
        };
    }

    public function isAdmin(): bool
    {
        return in_array($this, self::adminRoles(), true);
    }

    public static function adminRoles(): array
    {
        return [self::SuperAdmin, self::Admin, self::SubAdmin];
    }
}
