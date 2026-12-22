<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;
use App\Support\SchoolSubjectCatalogue;
use Illuminate\Validation\Validator;

class UpdateMentorProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'tutor';
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('languages'))) {
            $this->merge(['languages' => array_map('trim', explode(',', $this->input('languages')))]);
        }
    }

    public function rules(): array
    {
        return [
            'headline' => ['nullable', 'string', 'max:160'],
            'about' => ['nullable', 'string', 'max:2500'],
            'qualification' => ['nullable', 'string', 'max:160'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'experience_years' => ['required', 'integer', 'between:0,60'],
            'submit_for_review' => ['sometimes', 'boolean'],
            'modes' => ['required', 'array', 'min:1'],
            'modes.*' => ['required', 'in:home,online'],
            'fee_home_monthly' => ['nullable', 'integer', 'between:0,1000000'],
            'fee_per_minute' => ['nullable', 'numeric', 'decimal:0,2', 'between:1,16000'],
            'languages' => ['nullable', 'array', 'max:20'],
            'languages.*' => ['nullable', 'string', 'max:50', 'regex:/^[\p{L}\p{M}\s]+$/u'],
            'rates' => ['nullable', 'array:15,30,60'],
            'rates.15' => ['nullable', 'integer', 'between:0,1000000'],
            'rates.30' => ['nullable', 'integer', 'between:0,1000000'],
            'rates.60' => ['nullable', 'integer', 'between:0,1000000'],
            'subjects' => ['nullable', 'array', 'max:20'],
            'subjects.*' => ['required', 'array:subject_id,class_level_id,board_id,stream_id'],
            'subjects.*.subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'subjects.*.class_level_id' => ['nullable', 'integer', 'exists:class_levels,id'],
            'subjects.*.board_id' => ['nullable', 'integer', 'exists:boards,id'],
            'subjects.*.stream_id' => ['nullable', 'integer', 'exists:streams,id'],
            'locality_ids' => ['nullable', 'array', 'max:12'],
            'locality_ids.*' => ['integer', 'distinct', 'exists:localities,id,active,1'],
            'availability' => ['nullable', 'array:1,2,3,4,5,6,7', 'max:7'],
            'availability.*.enabled' => ['nullable', 'boolean'],
            'availability.*.start_time' => ['nullable', 'date_format:H:i'],
            'availability.*.end_time' => ['nullable', 'date_format:H:i'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $subjectInput = $this->input('subjects', []);
            $rows = collect(is_array($subjectInput) ? $subjectInput : [])
                ->filter(fn ($row) => is_array($row) && (filled($row['subject_id'] ?? null) || filled($row['class_level_id'] ?? null)));

            $seen = [];
            foreach ($rows as $index => $row) {
                if (! is_array($row)) continue;
                if (blank($row['subject_id'] ?? null) || blank($row['class_level_id'] ?? null)) {
                    $validator->errors()->add("subjects.$index.subject_id", 'Choose both a subject and class level.');
                    continue;
                }

                $key = $row['subject_id'].'-'.$row['class_level_id'].'-'.($row['board_id'] ?? '').'-'.($row['stream_id'] ?? '');
                if (isset($seen[$key])) {
                    $validator->errors()->add("subjects.$index.subject_id", 'This subject and class combination is already listed.');
                }
                $seen[$key] = true;

                if ($validator->errors()->isNotEmpty()) continue;
                $offered = SchoolSubjectCatalogue::offers($row['subject_id'], $row['class_level_id'], $row['board_id'] ?? null, $row['stream_id'] ?? null);

                if (! $offered) {
                    $validator->errors()->add("subjects.$index.subject_id", 'Choose a subject offered for the selected class, board and stream.');
                }
            }

            $availability = $this->input('availability', []);
            foreach (is_array($availability) ? $availability : [] as $weekday => $slot) {
                if (! is_array($slot) || ! filter_var($slot['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) continue;
                if (! in_array((int) $weekday, range(1, 7), true)) {
                    $validator->errors()->add('availability', 'Choose a valid day for each availability slot.');
                    continue;
                }
                if (blank($slot['start_time'] ?? null) || blank($slot['end_time'] ?? null)) {
                    $validator->errors()->add("availability.$weekday.start_time", 'Choose both a start and end time for each selected day.');
                    continue;
                }
                if (($slot['end_time'] ?? '') <= ($slot['start_time'] ?? '')) {
                    $validator->errors()->add("availability.$weekday.end_time", 'The end time must be later than the start time.');
                }
            }
        }];
    }

    public function messages(): array
    {
        return [
            'modes.required' => 'Choose at least one way to teach.',
            'modes.min' => 'Choose at least one way to teach.',
            'experience_years.between' => 'Enter experience from 0 to 60 years.',
        ];
    }
}
