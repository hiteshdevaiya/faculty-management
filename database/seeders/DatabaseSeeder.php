<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AcademicAreaSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call([DemoAccountSeeder::class, DemoFacultySeeder::class]);
            $this->command?->info('Local demo sign-in');
            $this->command?->table(['Role', 'Email', 'Password'], app(DemoAccountSeeder::class)->credentialRows());
        }
    }
}
