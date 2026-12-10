<?php

namespace App\Actions\Faculty;

use App\Contracts\FacultyProfileRepository;
use App\Enums\PortalRole;
use App\Models\FacultyProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CreateFacultyProfile
{
    public function __construct(private FacultyProfileRepository $profiles) {}

    public function execute(array $data): FacultyProfile
    {
        $profile = DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'email' => Str::lower($data['login_email']), 'password' => Hash::make(Str::random(48)), 'is_active' => true]);
            $user->assignRole(PortalRole::Faculty);

            return $this->profiles->create($this->profileData($data, $user->id));
        });
        Password::sendResetLink(['email' => Str::lower($data['login_email'])]);

        return $profile;
    }

    private function profileData(array $data, int $userId): array
    {
        return ['user_id' => $userId, 'academic_area_id' => $data['academic_area_id'], 'name' => $data['name'], 'sort_name' => $data['sort_name'] ?: $data['name'], 'slug' => $this->uniqueSlug($data['slug'] ?? null, $data['name']), 'designation' => $data['designation'], 'email' => Str::lower($data['email']), 'photo_alt' => $data['photo_alt'] ?? null, 'brief_profile' => $data['brief_profile'] ?? null, 'is_active' => false];
    }

    private function uniqueSlug(?string $requested, string $name): string
    {
        $base = Str::slug($requested ?: $name) ?: 'faculty';
        if ($base === 'export') {
            $base = 'faculty-export';
        }
        $slug = $base;
        $suffix = 2;
        while (FacultyProfile::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
