<?php

namespace App\Http\Controllers\Public;

use App\Contracts\FacultyDirectoryRepository;
use App\Data\DirectoryFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\FacultyDirectoryRequest;
use App\Models\AcademicArea;
use Illuminate\View\View;

class FacultyDirectoryController extends Controller
{
    public function __construct(private FacultyDirectoryRepository $directory) {}

    public function index(FacultyDirectoryRequest $request): View
    {
        $filters = DirectoryFilters::from($request->validated());

        return view('faculty-directory.index', ['profiles' => $this->directory->paginate($filters), 'filters' => $filters, 'areas' => AcademicArea::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(['name', 'slug'])]);
    }

    public function show(string $facultyProfile): View
    {
        $profile = $this->directory->findActiveBySlug($facultyProfile);
        abort_unless($profile, 404);

        return view('faculty-directory.show', compact('profile'));
    }
}
