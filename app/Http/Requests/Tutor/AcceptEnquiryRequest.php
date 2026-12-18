<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcceptEnquiryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'starts_at' => ['required', 'date', 'after:now'],
            'meeting_link' => [
                Rule::requiredIf($this->route('enquiry')?->preferred_mode?->value === 'online'),
                'nullable', 'url:https', 'max:255',
            ],
        ];
    }
}
