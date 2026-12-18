<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'user_type' => ['required', Rule::in(['Student', 'Parent', 'Tutor', 'Other'])],
            'topic' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }
}
