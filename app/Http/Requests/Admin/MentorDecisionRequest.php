<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MentorDecisionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approved', 'changes_requested', 'rejected'])],
            'reason' => [
                Rule::requiredIf(fn () => in_array($this->input('decision'), ['changes_requested', 'rejected'], true)),
                'nullable', 'string', 'max:1000',
            ],
        ];
    }
}
