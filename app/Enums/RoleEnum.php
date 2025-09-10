<?php

namespace App\Enums;

enum RoleEnum : string
{
    use Enumerable;

    case Admin = 'admin';
    case Trainer = 'trainer';
    case Member = 'member';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Trainer => 'Trainer',
            self::Member => 'Member',
        };
    }
}