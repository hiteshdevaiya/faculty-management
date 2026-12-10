<?php

namespace Database\Seeders;

use App\Models\AcademicArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AcademicAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = ['Economics', 'Finance and Accounting', 'Information Systems', 'Marketing', 'Organizational Behaviour'];

        foreach ($areas as $order => $name) {
            AcademicArea::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true, 'sort_order' => $order],
            );
        }
    }
}
