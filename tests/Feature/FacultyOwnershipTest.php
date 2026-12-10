<?php

namespace Tests\Feature;

use App\Enums\PortalRole;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacultyOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_faculty_can_update_own_profile_but_not_another_faculty_child_record(): void
    {
        $this->role(PortalRole::Faculty);
        $area = AcademicArea::factory()->create();
        $owner = User::factory()->create();
        $owner->assignRole(PortalRole::Faculty);
        $profile = FacultyProfile::factory()->for($area, 'academicArea')->create(['user_id' => $owner->id]);
        $other = User::factory()->create();
        $other->assignRole(PortalRole::Faculty);
        $otherProfile = FacultyProfile::factory()->for($area, 'academicArea')->create(['user_id' => $other->id]);
        $qualification = $otherProfile->qualifications()->create(['degree' => 'PhD', 'institution' => 'Elsewhere', 'sort_order' => 0]);
        $this->actingAs($owner)->put(route('portal.profile.update'), ['name' => 'Updated Faculty', 'designation' => $profile->designation, 'academic_area_id' => $area->id, 'email' => $profile->email, 'photo_alt' => '', 'brief_profile' => 'Updated'])->assertRedirect();
        $this->assertDatabaseHas('faculty_profiles', ['id' => $profile->id, 'name' => 'Updated Faculty']);
        $this->actingAs($owner)->put(route('portal.qualifications.update', $qualification), ['degree' => 'Changed', 'institution' => 'Elsewhere', 'sort_order' => 0])->assertForbidden();
        $this->assertDatabaseHas('educational_qualifications', ['id' => $qualification->id, 'degree' => 'PhD']);
    }
}
