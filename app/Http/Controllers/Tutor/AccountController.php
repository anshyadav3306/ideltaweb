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
        'profile_completion' => 'Profile completion reminders',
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
        $emailChanged = $data['email'] !== $mentor->email;
        $mentor->fill(Arr::only($data, ['name', 'email', 'phone']));
        if ($emailChanged) $mentor->email_verified_at = null;
        $mentor->save();

        if ($emailChanged) {
            $mentor->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')->with('status', 'Your new email address needs verification before you can continue.');
        }

        return back()->with('status', 'Your account details were updated.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);
        $mentor = $request->user();
        $upload = $request->file('avatar');
        $remove = $request->boolean('remove_avatar');
        if (! $upload && ! $remove) {
            return back()->withErrors(['avatar' => 'Choose a photo to upload or select Remove current photo.']);
        }

        $oldAvatar = $mentor->avatar_path;
        $newAvatar = $upload?->store('avatars/'.$mentor->id, 'public');
        if ($upload && ! $newAvatar) {
            return back()->withErrors(['avatar' => 'The photo could not be saved. Please try again.']);
        }

        try {
            $mentor->forceFill(['avatar_path' => $newAvatar ?: null])->save();
        } catch (\Throwable $exception) {
            if ($newAvatar) Storage::disk('public')->delete($newAvatar);
            throw $exception;
        }

        if ($oldAvatar && $oldAvatar !== $newAvatar) Storage::disk('public')->delete($oldAvatar);

        return back()->with('status', $newAvatar ? 'Profile photo updated.' : 'Profile photo removed.');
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
