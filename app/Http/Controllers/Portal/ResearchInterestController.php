<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResearchInterestRequest;
use App\Models\ResearchInterest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResearchInterestController extends Controller
{
    public function store(ResearchInterestRequest $request): RedirectResponse
    {
        $request->user()->facultyProfile->researchInterests()->create($request->validated());

        return back()->with('status', 'Research interest added.');
    }

    public function update(ResearchInterestRequest $request, ResearchInterest $researchInterest): RedirectResponse
    {
        abort_unless($researchInterest->faculty_profile_id === $request->user()->facultyProfile->id, 403);
        $researchInterest->update($request->validated());

        return back()->with('status', 'Research interest updated.');
    }

    public function destroy(Request $request, ResearchInterest $researchInterest): RedirectResponse
    {
        $profile = $request->user()->facultyProfile;
        $this->authorize('manageChildren', $profile);
        abort_unless($researchInterest->faculty_profile_id === $profile->id, 403);
        $researchInterest->delete();

        return back()->with('status', 'Research interest removed.');
    }
}
