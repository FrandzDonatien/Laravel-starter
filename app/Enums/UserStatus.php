<?php

namespace App\Enums;

enum UserStatus: string
{
    case Active   = 'active';
    case Inactive = 'inactive';
    case Banned   = 'banned';
    case Pending  = 'pending';

    public function label(): string
    {
        return match($this) {
            self::Active   => 'Actif',
            self::Inactive => 'Inactif',
            self::Banned   => 'Banni',
            self::Pending  => 'En attente',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Active   => 'green',
            self::Inactive => 'gray',
            self::Banned   => 'red',
            self::Pending  => 'yellow',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
