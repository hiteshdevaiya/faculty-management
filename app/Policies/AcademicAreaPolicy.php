<?php

namespace App\Policies;

use App\Enums\PortalPermission;
use App\Enums\PortalRole;
use App\Models\User;

class AcademicAreaPolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(PortalRole::Admin) ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return $user->can(PortalPermission::ManageAcademicAreas->value);
    }

    public function create(User $user): bool
    {
        return $user->can(PortalPermission::ManageAcademicAreas->value);
    }

    public function update(User $user): bool
    {
        return $user->can(PortalPermission::ManageAcademicAreas->value);
    }

    public function delete(User $user): bool
    {
        return $user->can(PortalPermission::ManageAcademicAreas->value);
    }
}
