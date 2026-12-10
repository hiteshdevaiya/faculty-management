<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QualificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profile = $this->route('facultyProfile') ?? $this->user()?->facultyProfile;

        return $profile && $this->user()->can('manageChildren', $profile);
    }

    public function rules(): array
    {
        return ['degree' => ['required', 'string', 'max:150'], 'field_of_study' => ['nullable', 'string', 'max:180'], 'institution' => ['required', 'string', 'max:200'], 'completion_year' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 5)], 'sort_order' => ['required', 'integer', 'min:0', 'max:65535']];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['degree' => trim((string) $this->degree), 'field_of_study' => trim((string) $this->field_of_study) ?: null, 'institution' => trim((string) $this->institution)]);
    }
}
