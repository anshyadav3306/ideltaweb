<?php

namespace App\Http\Requests\Tutor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadMentorDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'tutor';
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['identity_document', 'qualification_document', 'teaching_certificate'])],
            'document' => ['required', 'file', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'document.mimetypes' => 'Upload a PDF, JPG, or PNG file.',
            'document.max' => 'Each document must be 5 MB or smaller.',
        ];
    }
}
