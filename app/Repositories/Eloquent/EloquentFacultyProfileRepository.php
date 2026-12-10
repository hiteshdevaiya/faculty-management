<?php

namespace App\Repositories\Eloquent;

use App\Contracts\FacultyProfileRepository;
use App\Models\FacultyProfile;

class EloquentFacultyProfileRepository implements FacultyProfileRepository
{
    public function create(array $attributes): FacultyProfile
    {
        return FacultyProfile::create($attributes);
    }

    public function update(FacultyProfile $profile, array $attributes): FacultyProfile
    {
        $profile->update($attributes);

        return $profile->refresh();
    }
}
