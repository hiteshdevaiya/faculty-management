<?php

namespace App\Http\Requests\Admin;

use App\Enums\PortalPermission;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFacultyStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(PortalPermission::ChangeFacultyStatus->value) ?? false;
    }

    public function rules(): array
    {
        return ['is_active' => ['required', 'boolean']];
    }
}
