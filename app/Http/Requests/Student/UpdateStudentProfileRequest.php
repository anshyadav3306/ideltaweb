<?php

namespace App\Http\Requests\Student;

use App\Support\SchoolSubjectCatalogue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UpdateStudentProfileRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role?->value === 'student'; }

    public function rules(): array
    {
        $student = $this->user()->studentProfile;
        $tab = $this->query('tab', 'personal');
        $minor = $this->input('date_of_birth') ? $this->isMinor() : ($student?->date_of_birth?->gt(now()->subYears(18)) ?? false);
        $rules = [];
        if ($tab === 'personal') $rules += [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:'.now()->toDateString()],
            'parent_name' => [Rule::requiredIf($minor), 'nullable', 'string', 'max:255'],
            'parent_phone' => [Rule::requiredIf($minor), 'nullable', 'string', 'max:20'],
            'parent_consent' => $minor && ! $student?->consent_at ? ['required', 'accepted'] : ['nullable', 'accepted'],
        ];
        if ($tab === 'study') $rules += [
            'class_level_id' => ['nullable', 'integer', 'exists:class_levels,id'],
            'board_id' => ['nullable', 'integer', 'exists:boards,id'],
            'stream_id' => ['nullable', 'integer', 'exists:streams,id'],
            'locality_id' => ['nullable', 'integer', 'exists:localities,id'],
        ];
        if ($tab === 'parents') $rules += [
            'parent_name' => [Rule::requiredIf($minor), 'nullable', 'string', 'max:255'],
            'parent_phone' => [Rule::requiredIf($minor), 'nullable', 'string', 'max:20'],
            'parent_consent' => $minor && ! $student?->consent_at ? ['required', 'accepted'] : ['nullable', 'accepted'],
        ];

        return $rules;
    }

    private function isMinor(): bool
    {
        $date = $this->input('date_of_birth');
        if (! $date) return false;
        try {

            return now()->parse($date)->gt(now()->subYears(18));
        } catch (\Throwable) {
            return false;
        }
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) return;
            if ($this->query('tab') === 'study') {
                $class = $this->input('class_level_id');
                $board = $this->input('board_id');
                $stream = $this->input('stream_id');
                if (($class && ! SchoolSubjectCatalogue::validContext($class, $board, $stream)) || (! $class && ($board || $stream))) {
                    $validator->errors()->add('board_id', 'Choose the board and, where applicable, stream for your class.');
                }
                return;
            }
            if ($validator->errors()->isNotEmpty() || $this->query('tab', 'personal') !== 'personal' || ! $this->filled('date_of_birth')) return;

            $minor = now()->parse($this->input('date_of_birth'))->gt(now()->subYears(18));
            if ($minor && (! $this->filled('parent_name') || ! $this->filled('parent_phone'))) {
                $validator->errors()->add('parent_name', 'Parent or guardian details are required for students under 18.');
            }
        }];
    }
}
