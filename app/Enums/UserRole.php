<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin   = 'admin';
    case Manager = 'manager';
    case User    = 'user';

    public function label(): string
    {
        return match($this) {
            self::Admin   => 'Administrateur',
            self::Manager => 'Manager',
            self::User    => 'Utilisateur',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Admin   => 'purple',
            self::Manager => 'blue',
            self::User    => 'gray',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::Admin   => ['*'],
            self::Manager => ['users.view', 'users.edit', 'reports.view'],
            self::User    => ['profile.view', 'profile.edit'],
        };
    }

    public function can(string $permission): bool
    {
        $perms = $this->permissions();
        return in_array('*', $perms) || in_array($permission, $perms);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
