<?php

namespace App\Repositories\Eloquent;

use App\Contracts\FacultyDirectoryRepository;
use App\Data\DirectoryFilters;
use App\Models\FacultyProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentFacultyDirectoryRepository implements FacultyDirectoryRepository
{
    public function paginate(DirectoryFilters $filters, int $perPage = 16): LengthAwarePaginator
    {
        return FacultyProfile::query()->select(['id', 'academic_area_id', 'name', 'slug', 'designation', 'photo_alt'])
            ->with(['academicArea:id,name,slug', 'media'])
            ->where('is_active', true)
            ->when($filters->query, function ($query, string $term) {
                $query->where(fn ($names) => $names->where('name', 'like', $term.'%')->orWhere('name', 'like', '% '.$term.'%'));
            })
            ->when($filters->area, fn ($query, string $area) => $query->whereHas('academicArea', fn ($areas) => $areas->where('slug', $area)->where('is_active', true)))
            ->when($filters->designation, fn ($query, string $designation) => $query->where('designation', $designation))
            ->orderBy('sort_name')->orderBy('id')->paginate($perPage)->withQueryString();
    }

    public function findActiveBySlug(string $slug): ?FacultyProfile
    {
        return FacultyProfile::query()->where('slug', $slug)->where('is_active', true)
            ->with(['academicArea', 'qualifications', 'researchInterests', 'experiences', 'media'])->first();
    }
}
