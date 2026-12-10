<?php

namespace App\Policies;

use App\Enums\PortalPermission;
use App\Enums\PortalRole;
use App\Models\FacultyProfile;
use App\Models\User;

class FacultyProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(PortalPermission::ViewFaculty->value);
    }

    public function create(User $user): bool
    {
        return $user->can(PortalPermission::CreateFaculty->value);
    }

    public function view(User $user, FacultyProfile $profile): bool
    {
        return $user->can(PortalPermission::ViewFaculty->value) && ($user->hasRole(PortalRole::Admin) || $profile->user_id === $user->id);
    }

    public function update(User $user, FacultyProfile $profile): bool
    {
        return $user->can(PortalPermission::UpdateFaculty->value) && ($user->hasRole(PortalRole::Admin) || $profile->user_id === $user->id);
    }

    public function manageChildren(User $user, FacultyProfile $profile): bool
    {
        return $this->update($user, $profile);
    }

    public function changeStatus(User $user): bool
    {
        return $user->can(PortalPermission::ChangeFacultyStatus->value);
    }

    public function delete(User $user): bool
    {
        return $user->can(PortalPermission::DeleteFaculty->value);
    }

    public function restore(User $user): bool
    {
        return $user->can(PortalPermission::RestoreFaculty->value);
    }
}
