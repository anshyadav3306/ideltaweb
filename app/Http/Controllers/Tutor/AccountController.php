<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\UpdateMentorAccountRequest;
use App\Http\Requests\Tutor\UpdateMentorNotificationPreferencesRequest;
use App\Http\Requests\Tutor\UpdateMentorPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AccountController extends Controller
{
    private const EMAIL_EVENTS = [
        'request_updates' => 'Student request updates',
        'booking_updates' => 'Session updates',
        'review_updates' => 'Review moderation updates',
        'account_updates' => 'Account and security updates',
    ];

    public function show(Request $request): View
    {
        return view('panels.tutor.account', [
            'mentor' => $request->user(),
            'emailEvents' => self::EMAIL_EVENTS,
            'emailPreferences' => $request->user()->notification_preferences['email'] ?? [],
        ]);
    }

    public function update(UpdateMentorAccountRequest $request): RedirectResponse
    {
        $mentor = $request->user();
        $data = $request->validated();
        $avatar = $request->file('avatar');
        unset($data['avatar']);
        $emailChanged = $data['email'] !== $mentor->email;
        $oldAvatar = $mentor->avatar_path;
        $newAvatar = $avatar?->store('avatars/'.$mentor->id, 'public');
        $mentor->fill(Arr::only($data, ['name', 'email', 'phone']));
        if ($emailChanged) $mentor->email_verified_at = null;
        if ($newAvatar) $mentor->avatar_path = $newAvatar;
        $mentor->save();
        if ($newAvatar && $oldAvatar) Storage::disk('public')->delete($oldAvatar);

        if ($emailChanged) {
            $mentor->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')->with('status', 'Your new email address needs verification before you can continue.');
        }

        return back()->with('status', 'Your account details were updated.');
    }

    public function updatePassword(UpdateMentorPasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill(['password' => $request->validated('password')])->save();

        return back()->with('status', 'Your password was changed.');
    }

    public function updateNotifications(UpdateMentorNotificationPreferencesRequest $request): RedirectResponse
    {
        $submitted = $request->validated('email_preferences') ?? [];
        $preferences = [];
        foreach (array_keys(self::EMAIL_EVENTS) as $event) $preferences[$event] = (bool) ($submitted[$event] ?? false);

        $current = $request->user()->notification_preferences ?? [];
        $current['email'] = $preferences;
        $request->user()->forceFill(['notification_preferences' => $current])->save();

        return back()->with('status', 'Your email preferences were saved. In-app notifications remain available.');
    }
}
