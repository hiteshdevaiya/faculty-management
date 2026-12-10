<?php

namespace App\Actions\Faculty;

use App\Models\FacultyProfile;
use Illuminate\Support\Facades\DB;

class RestoreFacultyProfile
{
    public function execute(FacultyProfile $profile): void
    {
        DB::transaction(fn () => $profile->restore());
    }
}
