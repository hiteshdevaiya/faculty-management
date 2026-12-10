<?php

namespace App\Http\Requests\Admin;

use App\Enums\PortalPermission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcademicAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(PortalPermission::ManageAcademicAreas->value) ?? false;
    }

    public function rules(): array
    {
        $area = $this->route('academic_area');

        return ['name' => ['required', 'string', 'max:150', Rule::unique('academic_areas', 'name')->ignore($area)], 'slug' => ['required', 'alpha_dash', 'lowercase', 'max:160', Rule::unique('academic_areas', 'slug')->ignore($area)], 'description' => ['nullable', 'string', 'max:2000'], 'is_active' => ['required', 'boolean'], 'sort_order' => ['required', 'integer', 'min:0', 'max:65535']];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->name), 'slug' => strtolower(trim((string) $this->slug)), 'description' => trim((string) $this->description) ?: null, 'is_active' => $this->boolean('is_active')]);
    }
}
