<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCallbackRequest extends FormRequest
{
    protected $errorBag = 'callback';

    public function rules(): array
    {
        return [
            'callback_name' => ['required', 'string', 'max:255'],
            'callback_phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9\s-]{8,18}$/'],
        ];
    }
}
