<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RescheduleSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'tutor';
    }

    public function rules(): array
    {
        return [
            'starts_at' => ['required', 'date', 'after:now'],
            'meeting_link' => [
                Rule::requiredIf($this->route('booking')?->mode?->value === 'online'),
                'nullable', 'url:https', 'max:255',
            ],
        ];
    }
}
