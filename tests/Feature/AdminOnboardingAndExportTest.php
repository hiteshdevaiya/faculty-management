<?php

namespace Tests\Feature;

use App\Enums\PortalRole;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOnboardingAndExportTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->role(PortalRole::Admin);
        $this->role(PortalRole::Faculty);
        $admin = User::factory()->create();
        $admin->assignRole(PortalRole::Admin);

        return $admin;
    }

    public function test_admin_creates_linked_inactive_faculty_account_atomically(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $area = AcademicArea::factory()->create();
        $this->actingAs($admin)->post(route('admin.faculty.store'), ['name' => 'New Faculty', 'login_email' => 'login@example.test', 'email' => 'public@example.test', 'slug' => '', 'sort_name' => 'New Faculty', 'designation' => 'Professor', 'academic_area_id' => $area->id, 'photo_alt' => '', 'brief_profile' => 'Profile'])->assertRedirect();
        $user = User::where('email', 'login@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole(PortalRole::Faculty));
        $this->assertDatabaseHas('faculty_profiles', ['user_id' => $user->id, 'email' => 'public@example.test', 'slug' => 'new-faculty', 'is_active' => false]);
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_admin_can_upload_a_photo_when_creating_faculty(): void
    {
        Storage::fake(FacultyProfile::PHOTO_DISK);
        Notification::fake();
        $admin = $this->admin();
        $area = AcademicArea::factory()->create();

        $this->actingAs($admin)->post(route('admin.faculty.store'), [
            'name' => 'Photo Faculty',
            'login_email' => 'photo-login@example.test',
            'email' => 'photo-public@example.test',
            'designation' => 'Professor',
            'academic_area_id' => $area->id,
            'photo' => UploadedFile::fake()->image('faculty.jpg', 600, 600),
        ])->assertRedirect();

        $profile = FacultyProfile::where('email', 'photo-public@example.test')->firstOrFail();

        $this->assertNotNull($profile->currentPhoto());
        Storage::disk(FacultyProfile::PHOTO_DISK)->assertExists($profile->currentPhoto()->getPathRelativeToRoot());
    }

    public function test_filtered_export_is_authorized_and_escapes_formulas(): void
    {
        $admin = $this->admin();
        $area = AcademicArea::factory()->create(['name' => 'Finance', 'slug' => 'finance']);
        FacultyProfile::factory()->for($area, 'academicArea')->create(['name' => '=DANGEROUS', 'sort_name' => '=DANGEROUS']);
        $response = $this->actingAs($admin)->get(route('admin.faculty.export', ['area' => 'finance']));
        $response->assertOk();
        $this->assertStringContainsString("'=DANGEROUS", $response->streamedContent());
        $facultyRole = $this->role(PortalRole::Faculty);
        $faculty = User::factory()->create();
        $faculty->assignRole($facultyRole);
        $this->actingAs($faculty)->get(route('admin.faculty.export'))->assertForbidden();
    }
}
