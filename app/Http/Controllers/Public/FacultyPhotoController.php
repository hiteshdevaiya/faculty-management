<?php

namespace App\Http\Controllers\Public;

use App\Contracts\FacultyDirectoryRepository;
use App\Enums\FacultyPhotoVariant;
use App\Http\Controllers\Controller;
use App\Models\FacultyProfile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FacultyPhotoController extends Controller
{
    public function __construct(private FacultyDirectoryRepository $directory) {}

    public function __invoke(string $facultyProfile, FacultyPhotoVariant $conversion): StreamedResponse
    {
        $profile = $this->directory->findActiveBySlug($facultyProfile);
        abort_unless($profile, 404);
        $media = $profile->currentPhoto();
        abort_unless($media && $media->hasGeneratedConversion($conversion->value), 404);

        return Storage::disk(FacultyProfile::PHOTO_DISK)->response($media->getPathRelativeToRoot($conversion->value), null, ['Cache-Control' => 'public, max-age=86400']);
    }
}
