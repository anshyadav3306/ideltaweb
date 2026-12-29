<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMentorNotificationPreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'tutor';
    }

    public function rules(): array
    {
        return [
            'email_preferences' => ['nullable', 'array:request_updates,booking_updates,review_updates,account_updates,profile_completion'],
            'email_preferences.request_updates' => ['sometimes', 'boolean'],
            'email_preferences.booking_updates' => ['sometimes', 'boolean'],
            'email_preferences.review_updates' => ['sometimes', 'boolean'],
            'email_preferences.account_updates' => ['sometimes', 'boolean'],
            'email_preferences.profile_completion' => ['sometimes', 'boolean'],
        ];
    }
}
