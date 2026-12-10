<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicAreaRequest;
use App\Models\AcademicArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AcademicAreaController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', AcademicArea::class);

        return view('admin.areas.index', ['areas' => AcademicArea::withCount('facultyProfiles')->orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function store(AcademicAreaRequest $request): RedirectResponse
    {
        AcademicArea::create($request->validated());

        return back()->with('status', 'Academic area created.');
    }

    public function update(AcademicAreaRequest $request, AcademicArea $academic_area): RedirectResponse
    {
        $academic_area->update($request->validated());

        return back()->with('status', 'Academic area updated.');
    }

    public function destroy(AcademicArea $academic_area): RedirectResponse
    {
        $this->authorize('delete', $academic_area);
        if ($academic_area->facultyProfiles()->exists()) {
            return back()->withErrors(['area' => 'Reassign faculty before deleting this area.']);
        } $academic_area->delete();

        return back()->with('status', 'Academic area deleted.');
    }
}
