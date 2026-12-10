<?php

namespace Tests\Feature;

use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_only_shows_active_non_deleted_profiles_in_deterministic_order(): void
    {
        $area = AcademicArea::factory()->create();
        FacultyProfile::factory()->for($area, 'academicArea')->create(['name' => 'Zara Iyer', 'sort_name' => 'Zara Iyer']);
        FacultyProfile::factory()->for($area, 'academicArea')->create(['name' => 'Aarav Shah', 'sort_name' => 'Aarav Shah']);
        FacultyProfile::factory()->for($area, 'academicArea')->inactive()->create(['name' => 'Hidden Person']);
        $deleted = FacultyProfile::factory()->for($area, 'academicArea')->create(['name' => 'Deleted Person']);
        $deleted->delete();
        $this->get(route('faculty-directory.index'))->assertOk()->assertSeeInOrder(['Aarav Shah', 'Zara Iyer'])->assertDontSee('Hidden Person')->assertDontSee('Deleted Person');
    }

    public function test_search_and_area_filters_combine_and_pagination_retains_query(): void
    {
        $finance = AcademicArea::factory()->create(['name' => 'Finance', 'slug' => 'finance']);
        $marketing = AcademicArea::factory()->create(['name' => 'Marketing', 'slug' => 'marketing']);
        FacultyProfile::factory()->for($finance, 'academicArea')->create(['name' => 'Ananya Rao', 'sort_name' => 'Ananya Rao']);
        FacultyProfile::factory()->for($marketing, 'academicArea')->create(['name' => 'Ananya Sen', 'sort_name' => 'Ananya Sen']);
        FacultyProfile::factory()->for($finance, 'academicArea')->create(['name' => 'Vikram Rao', 'sort_name' => 'Vikram Rao']);
        $this->get(route('faculty-directory.index', ['q' => 'Ananya', 'area' => 'finance']))->assertOk()->assertSee('Ananya Rao')->assertDontSee('Ananya Sen')->assertDontSee('Vikram Rao');
        FacultyProfile::factory()->count(17)->for($finance, 'academicArea')->create();
        $this->get(route('faculty-directory.index', ['area' => 'finance', 'q' => '']))->assertOk()->assertSee('area=finance&amp;page=2', false);
    }

    public function test_inactive_deleted_and_unknown_profile_slugs_return_404(): void
    {
        $inactive = FacultyProfile::factory()->inactive()->create();
        $deleted = FacultyProfile::factory()->create();
        $deleted->delete();
        $this->get(route('faculty-directory.show', $inactive->slug))->assertNotFound();
        $this->get(route('faculty-directory.show', $deleted->slug))->assertNotFound();
        $this->get(route('faculty-directory.show', 'unknown-faculty'))->assertNotFound();
    }
}
