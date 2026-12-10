<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\QualificationRequest;
use App\Models\EducationalQualification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QualificationController extends Controller
{
    public function store(QualificationRequest $request): RedirectResponse
    {
        $request->user()->facultyProfile->qualifications()->create($request->validated());

        return back()->with('status', 'Qualification added.');
    }

    public function update(QualificationRequest $request, EducationalQualification $qualification): RedirectResponse
    {
        abort_unless($qualification->faculty_profile_id === $request->user()->facultyProfile->id, 403);
        $qualification->update($request->validated());

        return back()->with('status', 'Qualification updated.');
    }

    public function destroy(Request $request, EducationalQualification $qualification): RedirectResponse
    {
        $profile = $request->user()->facultyProfile;
        $this->authorize('manageChildren', $profile);
        abort_unless($qualification->faculty_profile_id === $profile->id, 403);
        $qualification->delete();

        return back()->with('status', 'Qualification removed.');
    }
}
