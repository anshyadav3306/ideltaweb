<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class DeleteStudentAccountRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->role?->value === 'student'; }
    public function rules(): array { return ['current_password' => ['required', 'current_password']]; }
}
