<?php

namespace Database\Factories;

use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacultyProfileFactory extends Factory
{
    protected $model = FacultyProfile::class;

    public function definition(): array
    {
        $name = fake()->unique()->name();

        return ['academic_area_id' => AcademicArea::factory(), 'name' => $name, 'sort_name' => $name, 'slug' => str($name.' '.fake()->unique()->randomNumber())->slug(), 'designation' => fake()->randomElement(['Professor', 'Associate Professor', 'Assistant Professor']), 'email' => fake()->unique()->safeEmail(), 'brief_profile' => fake()->paragraph(), 'is_active' => true, 'published_at' => now()];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false, 'published_at' => null]);
    }
}
