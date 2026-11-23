<?php

namespace App\Enums;

enum Roles: string
{
    case ADMIN = 'admin';
    case TEACHER = 'teacher';
    case STUDENT = 'student';

    public function level(): int
    {
        return match ($this) {
            self::ADMIN => 1,
            self::TEACHER => 2,
            self::STUDENT => 3
        };
    }
}
