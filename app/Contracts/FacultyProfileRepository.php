<?php

namespace App\Contracts;

use App\Models\FacultyProfile;

interface FacultyProfileRepository
{
    public function create(array $attributes): FacultyProfile;

    public function update(FacultyProfile $profile, array $attributes): FacultyProfile;
}
