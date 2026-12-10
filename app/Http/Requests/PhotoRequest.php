<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($profile = $this->route('facultyProfile') ?? $this->user()?->facultyProfile) && $this->user()->can('update', $profile);
    }

    public function rules(): array
    {
        return ['photo' => ['required', 'image', 'mimes:jpeg,png,webp', 'max:5120', 'dimensions:min_width=200,min_height=200,max_width=6000,max_height=6000']];
    }
}
