<?php

namespace App\Http\Requests\Student;

use App\Models\TutorProfile;
use App\Support\SchoolSubjectCatalogue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreStudentEnquiryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['home_tuition', 'doubt', 'general', 'demo'])],
            'submission_token' => ['required', 'uuid'],
            'tutor_profile_id' => [Rule::requiredIf(in_array($this->input('type'), ['general', 'demo'], true)), 'nullable', 'integer', 'exists:tutor_profiles,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'class_level_id' => ['required', 'integer', 'exists:class_levels,id'],
            'board_id' => ['nullable', 'integer', 'exists:boards,id'],
            'stream_id' => ['nullable', 'integer', 'exists:streams,id'],
            'locality_id' => [Rule::requiredIf($this->input('type') === 'home_tuition'), 'nullable', 'integer', 'exists:localities,id'],
            'duration_minutes' => ['nullable', 'integer', 'between:15,240'],
            'preferred_day' => ['required', 'date'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'message' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) return;

            if ($this->input('preferred_day') < now()->toDateString()) {
                $validator->errors()->add('preferred_day', 'Choose today or a future day in India time.');
                return;
            }

            $tutorId = $this->integer('tutor_profile_id');
            if (! SchoolSubjectCatalogue::validContext($this->input('class_level_id'), $this->input('board_id'), $this->input('stream_id'))) {
                $validator->errors()->add('board_id', 'Choose the board and, where applicable, stream for this class.');
                return;
            }
            if (! SchoolSubjectCatalogue::offers($this->input('subject_id'), $this->input('class_level_id'), $this->input('board_id'), $this->input('stream_id'))) {
                $validator->errors()->add('subject_id', 'Choose a subject offered for this board, class and stream.');
                return;
            }
            if (! $tutorId) return;

            $tutor = TutorProfile::query()->whereKey($tutorId)->with('user')->first();
            if (! $tutor || $tutor->verification_status !== 'approved' || $tutor->user?->status !== 'active' || ! $tutor->user?->hasVerifiedEmail()) {
                $validator->errors()->add('tutor_profile_id', 'That mentor is not verified and accepting requests right now.');
                return;
            }

            $requestedMode = $this->input('type') === 'home_tuition' ? 'home' : 'online';
            if (($tutor->modes || $this->input('type') === 'demo') && ! in_array($requestedMode, $tutor->modes ?? [], true)) {
                $validator->errors()->add('tutor_profile_id', 'That mentor does not currently offer the selected request mode.');
                return;
            }

            $teachesRequest = SchoolSubjectCatalogue::mentorTeaches(
                $tutor->id, $this->input('subject_id'), $this->input('class_level_id'),
                $this->input('board_id'), $this->input('stream_id')
            );

            if (! $teachesRequest) {
                $validator->errors()->add('subject_id', 'Choose a subject and class taught by this mentor.');
                return;
            }

            if ($this->filled('duration_minutes') && ! $tutor->rates()->where('duration_minutes', $this->integer('duration_minutes'))->exists()) {
                $validator->errors()->add('duration_minutes', 'Choose a session length listed by this mentor.');
            }
            if ($tutor->rates()->exists() && ! $this->filled('duration_minutes')) {
                $validator->errors()->add('duration_minutes', 'Choose a session length listed by this mentor.');
            }
            if ($this->input('preferred_day') === now()->toDateString() && $this->filled('preferred_time') && $this->input('preferred_time') <= now()->format('H:i')) {
                $validator->errors()->add('preferred_time', 'Choose a later time today.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Choose the kind of request.',
            'type.in' => 'Choose a supported request type.',
            'subject_id.required' => 'Choose a subject.',
            'class_level_id.required' => 'Choose a class or level.',
            'locality_id.required' => 'Choose your area for a home tuition request.',
            'preferred_day.required' => 'Choose a preferred day.',
            'preferred_time.required' => 'Choose a preferred time.',
            'message.required' => 'Tell the mentor what help you need.',
            'image.image' => 'Upload a JPG or PNG image.',
            'image.max' => 'The image must be 4 MB or smaller.',
        ];
    }
}
