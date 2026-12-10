<?php

namespace App\Actions\Faculty;

use App\Models\FacultyProfile;
use Illuminate\Support\Facades\DB;

class ChangeFacultyStatus
{
    public function execute(FacultyProfile $profile, bool $active): FacultyProfile
    {
        return DB::transaction(function () use ($profile, $active) {
            $profile->update(['is_active' => $active, 'published_at' => $active ? ($profile->published_at ?? now()) : $profile->published_at]);

            return $profile->refresh();
        });
    }
}
