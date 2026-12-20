<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse;
use Symfony\Component\HttpFoundation\Response;

class RoleRedirectLoginResponse implements LoginResponse
{
    public function toResponse($request): Response
    {
        $user = $request->user();
        $role = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;
        $destination = match ($role) {
            'student' => route('student.dashboard'),
            'tutor' => route('tutor.dashboard'),
            'admin', 'staff' => route('admin.dashboard'),
            default => route('home'),
        };

        if ($role === 'student' && $request->session()->has('student.pending_enquiry')) {
            $destination = route('request.create');
        }

        return $request->expectsJson()
            ? response()->json(['redirect' => $destination])
            : redirect()->intended($destination)->with('status', 'Signed in successfully.');
    }
}
