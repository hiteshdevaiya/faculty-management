<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcademicExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profile = $this->route('facultyProfile') ?? $this->user()?->facultyProfile;

        return $profile && $this->user()->can('manageChildren', $profile);
    }

    public function rules(): array
    {
        return ['job_title' => ['required', 'string', 'max:180'], 'institution' => ['required', 'string', 'max:200'], 'department' => ['nullable', 'string', 'max:180'], 'start_date' => ['nullable', 'date'], 'end_date' => ['nullable', 'date', 'after_or_equal:start_date', 'prohibited_if:is_current,1'], 'is_current' => ['required', 'boolean'], 'description' => ['nullable', 'string', 'max:2000'], 'sort_order' => ['required', 'integer', 'min:0', 'max:65535']];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['job_title' => trim((string) $this->job_title), 'institution' => trim((string) $this->institution), 'department' => trim((string) $this->department) ?: null, 'description' => trim((string) $this->description) ?: null, 'is_current' => $this->boolean('is_current'), 'end_date' => $this->boolean('is_current') ? null : ($this->end_date ?: null)]);
    }
}
