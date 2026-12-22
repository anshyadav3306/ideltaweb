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
            'quoted_fee' => ['required', 'integer', 'between:1,1000000'],
            'recurring_weekdays' => [Rule::requiredIf($this->route('enquiry')?->preferred_mode?->value === 'home'), 'array', 'min:1'],
            'recurring_weekdays.*' => ['required', 'string', Rule::in(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'])],
            'meeting_link' => [
                Rule::requiredIf($this->route('enquiry')?->preferred_mode?->value === 'online'),
                'nullable', 'url:https', 'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'quoted_fee.required' => 'Confirm the fee before accepting this request.',
            'quoted_fee.integer' => 'Enter the fee as a whole amount in rupees.',
            'quoted_fee.between' => 'Enter a fee from ₹1 to ₹1,000,000.',
        ];
    }
}
