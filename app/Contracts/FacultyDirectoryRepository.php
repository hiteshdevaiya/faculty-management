<?php

namespace App\Contracts;

use App\Data\DirectoryFilters;
use App\Models\FacultyProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface FacultyDirectoryRepository
{
    public function paginate(DirectoryFilters $filters, int $perPage = 16): LengthAwarePaginator;

    public function findActiveBySlug(string $slug): ?FacultyProfile;
}
