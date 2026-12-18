<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => "From: {$data['user_type']}\nTopic: {$data['topic']}\n\n{$data['message']}",
            'status' => 'new',
        ]);

        return redirect()->route('contact')->with('status', 'Your message has been sent.');
    }
}
