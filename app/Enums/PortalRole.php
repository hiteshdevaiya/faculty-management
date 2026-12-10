<?php

namespace App\Enums;

enum PortalRole: string
{
    case Admin = 'admin';
    case Faculty = 'faculty';

    /** @return list<PortalPermission> */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => PortalPermission::cases(),
            self::Faculty => [PortalPermission::ViewFaculty, PortalPermission::UpdateFaculty],
        };
    }
}
