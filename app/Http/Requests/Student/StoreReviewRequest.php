<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role?->value === 'student'; }

    public function rules(): array
    {
        return [
            'rating_overall' => ['required', 'integer', 'between:1,5'],
            'rating_qualification' => ['required', 'integer', 'between:1,5'],
            'rating_expertise' => ['required', 'integer', 'between:1,5'],
            'rating_communication' => ['required', 'integer', 'between:1,5'],
            'rating_value' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
