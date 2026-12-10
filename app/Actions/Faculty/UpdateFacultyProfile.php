<?php

namespace App\Actions\Faculty;

use App\Contracts\FacultyProfileRepository;
use App\Models\FacultyProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UpdateFacultyProfile
{
    public function __construct(private FacultyProfileRepository $profiles) {}

    public function execute(FacultyProfile $profile, array $data, bool $admin = false): FacultyProfile
    {
        $allowed = ['academic_area_id', 'name', 'designation', 'email', 'photo_alt', 'brief_profile'];
        if ($admin) {
            $allowed = [...$allowed, 'slug', 'sort_name'];
        }
        $attributes = array_intersect_key($data, array_flip($allowed));
        $attributes['email'] = Str::lower($attributes['email']);
        if (! $admin) {
            $attributes['sort_name'] = $attributes['name'];
        } elseif (blank($attributes['sort_name'] ?? null)) {
            $attributes['sort_name'] = $attributes['name'];
        }

        return DB::transaction(fn () => $this->profiles->update($profile, $attributes));
    }
}
