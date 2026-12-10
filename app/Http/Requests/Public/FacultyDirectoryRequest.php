<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class FacultyDirectoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['q' => ['nullable', 'string', 'max:150'], 'area' => ['nullable', 'string', 'max:160'], 'designation' => ['nullable', 'string', 'max:150'], 'page' => ['nullable', 'integer', 'min:1']];
    }

    protected function prepareForValidation(): void
    {
        foreach (['q', 'area', 'designation'] as $key) {
            if ($this->has($key)) {
                $this->merge([$key => preg_replace('/\s+/u', ' ', trim((string) $this->input($key))) ?: null]);
            }
        }
    }
}
