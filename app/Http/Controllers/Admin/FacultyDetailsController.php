<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Faculty\ReplaceFacultyPhoto;
use App\Enums\FacultyPhotoVariant;
use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicExperienceRequest;
use App\Http\Requests\PhotoRequest;
use App\Http\Requests\QualificationRequest;
use App\Http\Requests\ResearchInterestRequest;
use App\Models\AcademicExperience;
use App\Models\EducationalQualification;
use App\Models\FacultyProfile;
use App\Models\ResearchInterest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FacultyDetailsController extends Controller
{
    private function owns(FacultyProfile $profile, object $item): void
    {
        abort_unless($item->faculty_profile_id === $profile->id, 404);
    }

    public function showPhoto(FacultyProfile $facultyProfile): StreamedResponse
    {
        $this->authorize('view', $facultyProfile);
        $media = $facultyProfile->currentPhoto();
        abort_unless($media && $media->hasGeneratedConversion(FacultyPhotoVariant::Thumbnail->value), 404);

        return Storage::disk(FacultyProfile::PHOTO_DISK)->response($media->getPathRelativeToRoot(FacultyPhotoVariant::Thumbnail->value));
    }

    public function photo(PhotoRequest $request, FacultyProfile $facultyProfile, ReplaceFacultyPhoto $action): RedirectResponse
    {
        $action->execute($facultyProfile, $request->file('photo'));

        return back()->with('status', 'Photo updated.');
    }

    public function removePhoto(FacultyProfile $facultyProfile, ReplaceFacultyPhoto $action): RedirectResponse
    {
        $this->authorize('update', $facultyProfile);
        $action->remove($facultyProfile);

        return back()->with('status', 'Photo removed.');
    }

    public function storeQualification(QualificationRequest $request, FacultyProfile $facultyProfile): RedirectResponse
    {
        $facultyProfile->qualifications()->create($request->validated());

        return back()->with('status', 'Qualification added.');
    }

    public function updateQualification(QualificationRequest $request, FacultyProfile $facultyProfile, EducationalQualification $qualification): RedirectResponse
    {
        $this->owns($facultyProfile, $qualification);
        $qualification->update($request->validated());

        return back()->with('status', 'Qualification updated.');
    }

    public function deleteQualification(Request $request, FacultyProfile $facultyProfile, EducationalQualification $qualification): RedirectResponse
    {
        $this->authorize('manageChildren', $facultyProfile);
        $this->owns($facultyProfile, $qualification);
        $qualification->delete();

        return back()->with('status', 'Qualification removed.');
    }

    public function storeInterest(ResearchInterestRequest $request, FacultyProfile $facultyProfile): RedirectResponse
    {
        $facultyProfile->researchInterests()->create($request->validated());

        return back()->with('status', 'Interest added.');
    }

    public function updateInterest(ResearchInterestRequest $request, FacultyProfile $facultyProfile, ResearchInterest $researchInterest): RedirectResponse
    {
        $this->owns($facultyProfile, $researchInterest);
        $researchInterest->update($request->validated());

        return back()->with('status', 'Interest updated.');
    }

    public function deleteInterest(Request $request, FacultyProfile $facultyProfile, ResearchInterest $researchInterest): RedirectResponse
    {
        $this->authorize('manageChildren', $facultyProfile);
        $this->owns($facultyProfile, $researchInterest);
        $researchInterest->delete();

        return back()->with('status', 'Interest removed.');
    }

    public function storeExperience(AcademicExperienceRequest $request, FacultyProfile $facultyProfile): RedirectResponse
    {
        $facultyProfile->experiences()->create($request->validated());

        return back()->with('status', 'Experience added.');
    }

    public function updateExperience(AcademicExperienceRequest $request, FacultyProfile $facultyProfile, AcademicExperience $experience): RedirectResponse
    {
        $this->owns($facultyProfile, $experience);
        $experience->update($request->validated());

        return back()->with('status', 'Experience updated.');
    }

    public function deleteExperience(Request $request, FacultyProfile $facultyProfile, AcademicExperience $experience): RedirectResponse
    {
        $this->authorize('manageChildren', $facultyProfile);
        $this->owns($facultyProfile, $experience);
        $experience->delete();

        return back()->with('status', 'Experience removed.');
    }
}
