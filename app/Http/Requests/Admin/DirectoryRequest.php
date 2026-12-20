<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DirectoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:30'],
            'assignment' => ['nullable', 'in:assigned,unassigned'],
            'queue' => ['nullable', 'in:open'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
