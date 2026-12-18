<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\VerifyEmailResponse;

class RoleRedirectVerifyEmailResponse implements VerifyEmailResponse
{
    public function toResponse($request): RedirectResponse
    {
        if ($request->user()?->role?->value === 'student' && $request->session()->has('student.pending_enquiry')) {
            return redirect()->route('request.create')->with('status', 'Your email is verified. Review and send your saved request.');
        }

        $role = $request->user()?->role?->value;

        return redirect(match ($role) {
            'student' => route('student.dashboard'),
            'tutor' => route('tutor.dashboard'),
            'admin', 'staff' => route('admin.dashboard'),
            default => route('home'),
        })->with('status', 'Your email has been verified.');
    }
}
