<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Faculty\ReplaceFacultyPhoto;
use App\Actions\Faculty\UpdateFacultyProfile;
use App\Enums\FacultyPhotoVariant;
use App\Http\Controllers\Controller;
use App\Http\Requests\PhotoRequest;
use App\Http\Requests\UpdateFacultyProfileRequest;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    private function profile(Request $request)
    {
        return $request->user()->facultyProfile()->with(['academicArea', 'qualifications', 'researchInterests', 'experiences', 'media'])->firstOrFail();
    }

    public function show(Request $request): View
    {
        return view('portal.profile', ['profile' => $this->profile($request), 'areas' => AcademicArea::where('is_active', true)->orderBy('name')->get()]);
    }

    public function update(UpdateFacultyProfileRequest $request, UpdateFacultyProfile $action): RedirectResponse
    {
        $action->execute($request->user()->facultyProfile, $request->validated());

        return back()->with('status', 'Profile updated.');
    }

    public function photo(PhotoRequest $request, ReplaceFacultyPhoto $action): RedirectResponse
    {
        $action->execute($request->user()->facultyProfile, $request->file('photo'));

        return back()->with('status', 'Photo updated.');
    }

    public function destroyPhoto(Request $request, ReplaceFacultyPhoto $action): RedirectResponse
    {
        $profile = $request->user()->facultyProfile;
        $this->authorize('update', $profile);
        $action->remove($profile);

        return back()->with('status', 'Photo removed.');
    }

    public function showPhoto(Request $request): StreamedResponse
    {
        $profile = $request->user()->facultyProfile;
        $this->authorize('view', $profile);
        $media = $profile->currentPhoto();
        abort_unless($media && $media->hasGeneratedConversion(FacultyPhotoVariant::Thumbnail->value), 404);

        return Storage::disk(FacultyProfile::PHOTO_DISK)->response($media->getPathRelativeToRoot(FacultyPhotoVariant::Thumbnail->value));
    }
}
