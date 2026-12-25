<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'tutor';
    }

    public function rules(): array
    {
        return [
            'availability' => ['required', 'array:1,2,3,4,5,6,7'],
            'availability.*.enabled' => ['nullable', 'boolean'],
            'availability.*.start_time' => ['nullable', 'date_format:H:i'],
            'availability.*.end_time' => ['nullable', 'date_format:H:i'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            foreach ($this->input('availability', []) as $weekday => $slot) {
                if (! is_array($slot) || ! filter_var($slot['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) continue;
                if (! in_array((int) $weekday, range(1, 7), true)) {
                    $validator->errors()->add('availability', 'Choose a valid day for each availability slot.');
                    continue;
                }
                if (blank($slot['start_time'] ?? null) || blank($slot['end_time'] ?? null)) {
                    $validator->errors()->add("availability.$weekday.start_time", 'Choose both a start and end time for each selected day.');
                    continue;
                }
                if ($slot['end_time'] <= $slot['start_time']) {
                    $validator->errors()->add("availability.$weekday.end_time", 'The end time must be later than the start time.');
                }
            }
        }];
    }
}
