<?php

namespace App\Http\Requests\Admin;

use App\Enums\PortalPermission;
use App\Models\AcademicArea;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFacultyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(PortalPermission::CreateFaculty->value) ?? false;
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:150'], 'login_email' => ['required', 'email', 'max:191', 'unique:users,email'], 'email' => ['required', 'email', 'max:191', 'unique:faculty_profiles,email'], 'slug' => ['nullable', 'alpha_dash', 'lowercase', 'max:180', 'not_in:export', 'unique:faculty_profiles,slug'], 'sort_name' => ['nullable', 'string', 'max:150'], 'designation' => ['required', 'string', 'max:150'], 'academic_area_id' => ['required', 'integer', Rule::exists(AcademicArea::class, 'id')], 'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120', 'dimensions:min_width=200,min_height=200,max_width=6000,max_height=6000'], 'photo_alt' => ['nullable', 'string', 'max:180'], 'brief_profile' => ['nullable', 'string', 'max:5000']];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->name), 'email' => strtolower(trim((string) $this->email)), 'login_email' => strtolower(trim((string) $this->login_email)), 'slug' => strtolower(trim((string) $this->slug)), 'sort_name' => trim((string) $this->sort_name) ?: null]);
    }
}
