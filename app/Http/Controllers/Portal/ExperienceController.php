<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicExperienceRequest;
use App\Models\AcademicExperience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function store(AcademicExperienceRequest $request): RedirectResponse
    {
        $request->user()->facultyProfile->experiences()->create($request->validated());

        return back()->with('status', 'Experience added.');
    }

    public function update(AcademicExperienceRequest $request, AcademicExperience $experience): RedirectResponse
    {
        abort_unless($experience->faculty_profile_id === $request->user()->facultyProfile->id, 403);
        $experience->update($request->validated());

        return back()->with('status', 'Experience updated.');
    }

    public function destroy(Request $request, AcademicExperience $experience): RedirectResponse
    {
        $profile = $request->user()->facultyProfile;
        $this->authorize('manageChildren', $profile);
        abort_unless($experience->faculty_profile_id === $profile->id, 403);
        $experience->delete();

        return back()->with('status', 'Experience removed.');
    }
}
