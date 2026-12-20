<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCallbackRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class CallbackRequestController extends Controller
{
    public function store(StoreCallbackRequest $request): RedirectResponse
    {
        $data = $request->validated();

        ContactMessage::create([
            'name' => $data['callback_name'],
            'phone' => $data['callback_phone'],
            'email' => null,
            'message' => 'Callback requested from the website support widget.',
            'status' => 'new',
        ]);

        return back()->with('callback_status', 'Your callback request was sent to the iDelta team.');
    }
}
