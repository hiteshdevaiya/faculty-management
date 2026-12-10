<?php

namespace App\Enums;

enum DeletedFacultyFilter: string
{
    case Exclude = '';
    case Only = 'only';
    case Include = 'with';

    public function label(): string
    {
        return match ($this) {
            self::Exclude => 'Exclude',
            self::Only => 'Only deleted',
            self::Include => 'Include',
        };
    }
}
