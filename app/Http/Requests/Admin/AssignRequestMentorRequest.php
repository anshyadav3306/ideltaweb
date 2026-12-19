<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignRequestMentorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role?->value, ['admin', 'staff'], true);
    }

    public function rules(): array
    {
        return ['tutor_profile_id' => ['required', 'integer', Rule::exists('tutor_profiles', 'id')]];
    }
}
