<?php

namespace Database\Factories;

use App\Models\AcademicArea;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicAreaFactory extends Factory
{
    protected $model = AcademicArea::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return ['name' => str($name)->title(), 'slug' => str($name)->slug(), 'description' => fake()->sentence(), 'is_active' => true, 'sort_order' => 0];
    }
}
