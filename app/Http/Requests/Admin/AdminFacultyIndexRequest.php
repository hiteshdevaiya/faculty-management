<?php

namespace App\Http\Requests\Admin;

use App\Enums\DeletedFacultyFilter;
use App\Enums\FacultyStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminFacultyIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:191'],
            'area' => ['nullable', 'string', 'max:160'],
            'designation' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::enum(FacultyStatus::class)->only(FacultyStatus::publicationOptions())],
            'deleted' => ['nullable', Rule::enum(DeletedFacultyFilter::class)],
        ];
    }
}
