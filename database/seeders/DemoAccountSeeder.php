<?php

namespace Database\Seeders;

use App\Enums\PortalRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    public const STAFF_EMAIL = 'meera.iyer@example.test';

    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        foreach ($this->accounts() as [$role, $name, $email, $password]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => $password,
                'is_active' => true,
            ]);

            $user->assignRole($role);
        }
    }

    public function credentialRows(): array
    {
        return array_map(function (array $account): array {
            [$role, , $email, $password] = $account;
            $user = User::where('email', $email)->first();
            $usable = $user?->is_active && $user->hasRole($role) && Hash::check($password, $user->password);

            return [$role === PortalRole::Admin ? 'Admin' : 'Staff (faculty)', $email, $usable ? $password : 'Use existing credentials'];
        }, $this->accounts());
    }

    private function accounts(): array
    {
        return [
            [PortalRole::Admin, 'Directory Administrator', 'admin@example.test', 'admin@123'],
            [PortalRole::Faculty, 'Dr. Meera Iyer', self::STAFF_EMAIL, 'staff-demo-2026'],
        ];
    }
}
