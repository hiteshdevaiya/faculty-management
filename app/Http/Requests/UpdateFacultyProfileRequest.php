<?php

namespace App\Http\Requests;

use App\Enums\PortalRole;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacultyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profile = $this->route('facultyProfile') ?? $this->user()?->facultyProfile;

        return $profile instanceof FacultyProfile && $this->user()->can('update', $profile);
    }

    public function rules(): array
    {
        $profile = $this->route('facultyProfile') ?? $this->user()->facultyProfile;
        $admin = $this->user()->hasRole(PortalRole::Admin);
        $rules = ['name' => ['required', 'string', 'max:150'], 'designation' => ['required', 'string', 'max:150'], 'academic_area_id' => ['required', 'integer', Rule::exists(AcademicArea::class, 'id')->when(! $admin, fn ($q) => $q->where('is_active', true))], 'email' => ['required', 'email', 'max:191', Rule::unique('faculty_profiles', 'email')->ignore($profile)], 'photo_alt' => ['nullable', 'string', 'max:180'], 'brief_profile' => ['nullable', 'string', 'max:5000']];
        if ($admin) {
            $rules['slug'] = ['required', 'alpha_dash', 'lowercase', 'max:180', 'not_in:export', Rule::unique('faculty_profiles', 'slug')->ignore($profile)];
            $rules['sort_name'] = ['nullable', 'string', 'max:150'];
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'designation', 'email', 'photo_alt', 'brief_profile', 'slug', 'sort_name'] as $key) {
            if ($this->has($key)) {
                $value = trim((string) $this->input($key));
                $data[$key] = $value === '' ? null : $value;
            }
        } if (isset($data['email'])) {
            $data['email'] = strtolower($data['email']);
        } if (isset($data['slug'])) {
            $data['slug'] = strtolower($data['slug']);
        } $this->merge($data);
    }
}
