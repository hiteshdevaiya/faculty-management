<?php

namespace App\Enums;

enum FacultyStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Deleted = 'deleted';

    public static function fromActive(bool $active): self
    {
        return $active ? self::Active : self::Inactive;
    }

    /** @return list<self> */
    public static function publicationOptions(): array
    {
        return [self::Active, self::Inactive];
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
