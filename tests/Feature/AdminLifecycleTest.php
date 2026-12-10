<?php

namespace Tests\Feature;

use App\Enums\DeletedFacultyFilter;
use App\Enums\FacultyStatus;
use App\Enums\PortalRole;
use App\Models\FacultyProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_filters_profiles_by_publication_and_deletion_state(): void
    {
        $this->role(PortalRole::Admin);
        $admin = User::factory()->create();
        $admin->assignRole(PortalRole::Admin);
        FacultyProfile::factory()->create(['name' => 'Published Faculty']);
        FacultyProfile::factory()->inactive()->create(['name' => 'Draft Faculty']);
        FacultyProfile::factory()->inactive()->create(['name' => 'Archived Faculty'])->delete();

        $this->actingAs($admin)->get(route('admin.faculty.index', ['status' => FacultyStatus::Inactive->value]))
            ->assertOk()->assertSee('Draft Faculty')->assertDontSee('Published Faculty')->assertDontSee('Archived Faculty');

        $this->get(route('admin.faculty.index', ['deleted' => DeletedFacultyFilter::Only->value]))
            ->assertOk()->assertSee('Archived Faculty')->assertDontSee('Draft Faculty');

        $this->getJson(route('admin.faculty.index', ['status' => FacultyStatus::Deleted->value]))
            ->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_admin_can_deactivate_soft_delete_and_restore_a_profile(): void
    {
        $this->role(PortalRole::Admin);
        $admin = User::factory()->create();
        $admin->assignRole(PortalRole::Admin);
        $profile = FacultyProfile::factory()->create(['name' => 'Public Faculty', 'slug' => 'public-faculty']);
        $this->actingAs($admin)->patch(route('admin.faculty.status.update', $profile), ['is_active' => false])->assertRedirect();
        $this->get(route('faculty-directory.show', $profile->slug))->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.faculty.destroy', $profile))->assertRedirect();
        $this->assertSoftDeleted($profile);
        $this->actingAs($admin)->post(route('admin.faculty.restore', $profile->id))->assertRedirect();
        $this->assertDatabaseHas('faculty_profiles', ['id' => $profile->id, 'deleted_at' => null, 'is_active' => false]);
    }

    public function test_role_middleware_rejects_faculty_from_admin_routes(): void
    {
        $this->role(PortalRole::Faculty);
        $faculty = User::factory()->create();
        $faculty->assignRole(PortalRole::Faculty);
        $this->actingAs($faculty)->get(route('admin.faculty.index'))->assertForbidden();
    }
}
