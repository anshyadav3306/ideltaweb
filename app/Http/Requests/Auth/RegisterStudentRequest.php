<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Throwable;

class RegisterStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ! $this->user();
    }

    public function rules(): array
    {
        $minor = $this->isMinor();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(12)],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'parent_name' => [Rule::requiredIf($minor), 'nullable', 'string', 'max:255'],
            'parent_phone' => [Rule::requiredIf($minor), 'nullable', 'string', 'max:20'],
            'parent_consent' => $minor ? ['required', 'accepted'] : ['prohibited'],
            'role' => ['prohibited'],
            'status' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'Enter a valid email address.',
            'email.unique' => 'An account already uses this email address.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'Choose a password with at least 12 characters.',
            'date_of_birth.before_or_equal' => 'Date of birth cannot be in the future.',
            'parent_name.required' => 'A parent or guardian name is required for students under 18.',
            'parent_phone.required' => 'A parent or guardian phone is required for students under 18.',
            'parent_consent.required' => 'Parent or guardian consent is required for students under 18.',
            'parent_consent.accepted' => 'Please confirm that your parent or guardian consents to this student account and its learning requests.',
            'role.prohibited' => 'Account type is selected by the registration page.',
            'status.prohibited' => 'Account status cannot be selected during registration.',
        ];
    }

    public function isMinor(): bool
    {
        try {

            return filled($this->input('date_of_birth'))
                && now()->parse($this->input('date_of_birth'))->gt(now()->subYears(18));
        } catch (Throwable) {
            return false;
        }
    }
}
