<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResearchInterestRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profile = $this->route('facultyProfile') ?? $this->user()?->facultyProfile;

        return $profile && $this->user()->can('manageChildren', $profile);
    }

    public function rules(): array
    {
        $profile = $this->route('facultyProfile') ?? $this->user()->facultyProfile;
        $interest = $this->route('researchInterest');

        return ['name' => ['required', 'string', 'max:180'], 'normalized_name' => [Rule::unique('research_interests')->where('faculty_profile_id', $profile->id)->ignore($interest)], 'sort_order' => ['required', 'integer', 'min:0', 'max:65535']];
    }

    protected function prepareForValidation(): void
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $this->name));
        $this->merge(['name' => $name, 'normalized_name' => mb_strtolower($name)]);
    }
}
