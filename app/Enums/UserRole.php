<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Operator = 'operator';
    case Reviewer = 'reviewer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Operator => 'Operator PPID',
            self::Reviewer => 'Reviewer / Pengawas',
        };
    }

    public function canManageContent(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Operator], true);
    }

    public function canManageUsersAndSecurity(): bool
    {
        return $this === self::SuperAdmin;
    }
}
