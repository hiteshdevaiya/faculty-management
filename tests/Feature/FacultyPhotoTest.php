<?php

namespace Tests\Feature;

use App\Enums\FacultyPhotoVariant;
use App\Enums\PortalRole;
use App\Models\FacultyProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacultyPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_replacement_keeps_previous_photo_and_private_delivery_respects_visibility(): void
    {
        Storage::fake('private');
        $this->role(PortalRole::Faculty);
        $user = User::factory()->create();
        $user->assignRole(PortalRole::Faculty);
        $profile = FacultyProfile::factory()->create(['user_id' => $user->id, 'slug' => 'photo-person']);
        $this->actingAs($user)->put(route('portal.profile.photo.update'), ['photo' => UploadedFile::fake()->image('first.jpg', 600, 600)])->assertRedirect();
        $firstId = $profile->fresh()->currentPhoto()->id;
        $this->actingAs($user)->put(route('portal.profile.photo.update'), ['photo' => UploadedFile::fake()->create('broken.txt', 10, 'text/plain')])->assertSessionHasErrors('photo');
        $this->assertSame($firstId, $profile->fresh()->currentPhoto()->id);
        $this->get(route('faculty-directory.photo', [$profile->slug, FacultyPhotoVariant::Thumbnail->value]))->assertOk();
        $this->get(route('faculty-directory.photo', [$profile->slug, 'original']))->assertNotFound();
        $profile->update(['is_active' => false]);
        $this->get(route('faculty-directory.photo', [$profile->slug, FacultyPhotoVariant::Thumbnail->value]))->assertNotFound();
        $profile->delete();
        $this->get(route('faculty-directory.photo', [$profile->slug, FacultyPhotoVariant::Thumbnail->value]))->assertNotFound();
    }
}
