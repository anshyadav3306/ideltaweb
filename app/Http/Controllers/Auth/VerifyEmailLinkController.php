<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifyEmailLinkController extends Controller
{
    public function continue(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user?->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->withErrors(['verification' => 'Click the link in your email first, then continue here.']);
        }

        if ($user->role?->value === 'student' && $request->session()->has('student.pending_enquiry')) {
            return redirect()->route('request.create')->with('status', 'Email verified successfully. Review and send your saved request.');
        }

        $destination = match ($user->role?->value) {
            'student' => route('student.dashboard'),
            'tutor' => route('tutor.dashboard'),
            'admin', 'staff' => route('admin.dashboard'),
            default => route('home'),
        };

        return redirect($destination)->with('status', 'Email verified successfully.');
    }

    public function __invoke(Request $request, string $id, string $hash): View
    {
        $user = User::query()->findOrFail($id);

        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return view('auth.email-verified', [
            'email' => $user->email,
            'verifiedAt' => $user->email_verified_at,
        ]);
    }
}
