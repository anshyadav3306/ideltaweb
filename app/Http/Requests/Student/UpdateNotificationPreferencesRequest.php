<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationPreferencesRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role?->value === 'student'; }

    public function rules(): array
    {
        return [
            'email_preferences' => ['nullable', 'array'],
            'email_preferences.request_updates' => ['sometimes', 'boolean'],
            'email_preferences.booking_updates' => ['sometimes', 'boolean'],
            'email_preferences.review_updates' => ['sometimes', 'boolean'],
            'email_preferences.account_updates' => ['sometimes', 'boolean'],
            'email_preferences.profile_completion' => ['sometimes', 'boolean'],
        ];
    }
}
