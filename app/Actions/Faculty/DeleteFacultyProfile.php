<?php

namespace App\Actions\Faculty;

use App\Models\FacultyProfile;
use Illuminate\Support\Facades\DB;

class DeleteFacultyProfile
{
    public function execute(FacultyProfile $profile): void
    {
        DB::transaction(function () use ($profile) {
            $profile->update(['is_active' => false]);
            $profile->delete();
        });
    }
}
