<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateMentorPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'tutor';
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(12)],
        ];
    }
}
