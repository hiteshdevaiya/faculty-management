<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Faculty\ChangeFacultyStatus;
use App\Actions\Faculty\CreateFacultyProfile;
use App\Actions\Faculty\DeleteFacultyProfile;
use App\Actions\Faculty\ReplaceFacultyPhoto;
use App\Actions\Faculty\RestoreFacultyProfile;
use App\Actions\Faculty\UpdateFacultyProfile;
use App\Enums\DeletedFacultyFilter;
use App\Enums\FacultyStatus;
use App\Enums\PortalPermission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminFacultyIndexRequest;
use App\Http\Requests\Admin\StoreFacultyProfileRequest;
use App\Http\Requests\Admin\UpdateFacultyStatusRequest;
use App\Http\Requests\UpdateFacultyProfileRequest;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FacultyController extends Controller
{
    public function index(AdminFacultyIndexRequest $request): View
    {
        $this->authorize('viewAny', FacultyProfile::class);
        $profiles = $this->filtered($request)->with(['academicArea', 'media'])->paginate(20)->withQueryString();

        return view('admin.faculty.index', ['profiles' => $profiles, 'areas' => AcademicArea::orderBy('name')->get()]);
    }

    public function create(): View
    {
        $this->authorize('create', FacultyProfile::class);

        return view('admin.faculty.form', ['profile' => new FacultyProfile, 'areas' => AcademicArea::orderBy('name')->get()]);
    }

    public function store(StoreFacultyProfileRequest $request, CreateFacultyProfile $action, ReplaceFacultyPhoto $replacePhoto): RedirectResponse
    {
        $profile = $action->execute($request->safe()->except('photo'));

        if ($request->hasFile('photo')) {
            $replacePhoto->execute($profile, $request->file('photo'));
        }

        return redirect()->route('admin.faculty.edit', $profile)->with('status', 'Faculty profile created successfully.');
    }

    public function edit(FacultyProfile $facultyProfile): View
    {
        $this->authorize('update', $facultyProfile);

        return view('admin.faculty.form', ['profile' => $facultyProfile->load(['user', 'academicArea', 'qualifications', 'researchInterests', 'experiences', 'media']), 'areas' => AcademicArea::orderBy('name')->get()]);
    }

    public function update(UpdateFacultyProfileRequest $request, FacultyProfile $facultyProfile, UpdateFacultyProfile $action): RedirectResponse
    {
        $action->execute($facultyProfile, $request->validated(), true);

        return back()->with('status', 'Faculty profile updated.');
    }

    public function status(UpdateFacultyStatusRequest $request, FacultyProfile $facultyProfile, ChangeFacultyStatus $action): RedirectResponse
    {
        $this->authorize('changeStatus', $facultyProfile);
        $action->execute($facultyProfile, $request->boolean('is_active'));

        return back()->with('status', 'Faculty status updated.');
    }

    public function destroy(FacultyProfile $facultyProfile, DeleteFacultyProfile $action): RedirectResponse
    {
        $this->authorize('delete', $facultyProfile);
        $action->execute($facultyProfile);

        return back()->with('status', 'Faculty profile moved to deleted records.');
    }

    public function restore(int $facultyProfile, RestoreFacultyProfile $action): RedirectResponse
    {
        $profile = FacultyProfile::withTrashed()->findOrFail($facultyProfile);
        $this->authorize('restore', $profile);
        $action->execute($profile);

        return back()->with('status', 'Faculty profile restored as inactive.');
    }

    public function export(AdminFacultyIndexRequest $request): StreamedResponse
    {
        abort_unless($request->user()->can(PortalPermission::ExportFaculty->value), 403);
        $query = $this->filtered($request)->with(['academicArea', 'qualifications', 'researchInterests', 'experiences']);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Faculty name', 'Designation', 'Academic area', 'Email', 'Status', 'Brief profile', 'Qualifications', 'Research interests', 'Academic experience', 'Updated']);
            $safe = fn ($value) => preg_match('/^[=+\-@]/', (string) $value) ? "'".$value : $value;
            $query->chunkById(200, function ($profiles) use ($out, $safe) {
                foreach ($profiles as $profile) {
                    fputcsv($out, array_map($safe, [$profile->name, $profile->designation, $profile->academicArea->name, $profile->email, $profile->status()->label(), $profile->brief_profile, $profile->qualifications->map(fn ($q) => $q->degree.' — '.$q->institution)->join(' | '), $profile->researchInterests->pluck('name')->join(' | '), $profile->experiences->map(fn ($e) => $e->job_title.' — '.$e->institution)->join(' | '), $profile->updated_at->toIso8601String()]));
                }
            });
            fclose($out);
        }, 'faculty-export-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(AdminFacultyIndexRequest $request): Builder
    {
        $query = FacultyProfile::query()
            ->when($request->input('q'), fn ($query, $term) => $query->where(fn ($fields) => $fields
                ->where('name', 'like', '%'.trim($term).'%')
                ->orWhere('email', 'like', '%'.trim($term).'%')))
            ->when($request->input('area'), fn ($query, $area) => $query
                ->whereHas('academicArea', fn ($areas) => $areas->where('slug', $area)))
            ->when($request->input('designation'), fn ($query, $designation) => $query
                ->where('designation', 'like', '%'.trim($designation).'%'));

        $status = $request->enum('status', FacultyStatus::class);
        if ($status !== null) {
            $query->where('is_active', $status === FacultyStatus::Active);
        }

        match ($request->enum('deleted', DeletedFacultyFilter::class, DeletedFacultyFilter::Exclude)) {
            DeletedFacultyFilter::Only => $query->onlyTrashed(),
            DeletedFacultyFilter::Include => $query->withTrashed(),
            DeletedFacultyFilter::Exclude => null,
        };

        return $query->orderBy('sort_name')->orderBy('id');
    }
}
