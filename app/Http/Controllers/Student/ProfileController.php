<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\DeleteStudentAccountRequest;
use App\Http\Requests\Student\UpdateNotificationPreferencesRequest;
use App\Http\Requests\Student\UpdateStudentPasswordRequest;
use App\Http\Requests\Student\UpdateStudentProfileRequest;
use App\Models\Enquiry;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const EMAIL_EVENTS = [
        'request_updates' => 'Request updates',
        'booking_updates' => 'Session updates',
        'review_updates' => 'Review moderation updates',
        'account_updates' => 'Account and security updates',
    ];

    public function show(Request $request): View
    {
        $student = $request->user();
        $this->authorize('view', $student);
        $profile = $student->studentProfile()->firstOrCreate([]);
        $tab = $request->query('tab', 'personal');
        $tabs = ['personal', 'study', 'parents', 'password', 'notifications', 'delete'];
        if (! in_array($tab, $tabs, true)) $tab = 'personal';

        return view('student.profile.show', [
            'student' => $student,
            'profile' => $profile->load(['classLevel', 'board', 'stream', 'locality']),
            'activeTab' => $tab,
            'tabs' => $tabs,
            'classLevels' => \App\Models\ClassLevel::query()->orderBy('sort')->get(),
            'boards' => \App\Models\Board::query()->orderBy('name')->get(),
            'streams' => \App\Models\Stream::query()->orderBy('name')->get(),
            'subjectOptions' => \App\Support\SchoolSubjectCatalogue::options(),
            'localities' => \App\Models\Locality::query()->where('active', true)->orderBy('name')->get(),
            'emailEvents' => self::EMAIL_EVENTS,
            'emailPreferences' => $student->notification_preferences['email'] ?? [],
        ]);
    }

    public function update(UpdateStudentProfileRequest $request): RedirectResponse
    {
        $student = $request->user();
        $profile = $student->studentProfile()->firstOrCreate([]);
        $this->authorize('update', $profile);
        $data = $request->validated();
        $avatar = $request->file('avatar');
        unset($data['avatar'], $data['parent_consent']);

        $oldAvatar = $student->avatar_path;
        $emailChanged = isset($data['email']) && $data['email'] !== $student->email;
        $newAvatar = $avatar?->store('avatars/'.$student->id, 'public');
        $student->fill(Arr::only($data, ['name', 'email', 'phone']));
        if ($emailChanged) $student->email_verified_at = null;
        if ($newAvatar) $student->avatar_path = $newAvatar;
        $student->save();

        if (isset($data['date_of_birth'])) $profile->date_of_birth = $data['date_of_birth'];
        $profile->fill(Arr::only($data, ['class_level_id', 'board_id', 'stream_id', 'locality_id']));
        $minor = $profile->date_of_birth?->gt(now()->subYears(18)) ?? false;
        if (array_key_exists('parent_name', $data) || array_key_exists('parent_phone', $data)) {
            $profile->parent_name = $data['parent_name'] ?? null;
            $profile->parent_phone = $data['parent_phone'] ?? null;
            if ($request->boolean('parent_consent')) $profile->consent_at = now();
        }
        if (! $minor) {
            $profile->parent_name = null;
            $profile->parent_phone = null;
            $profile->consent_at = null;
        }
        $profile->save();

        if ($newAvatar && $oldAvatar) Storage::disk('public')->delete($oldAvatar);
        if ($emailChanged) $student->sendEmailVerificationNotification();

        return back()->with('status', 'Your profile was updated.');
    }

    public function updatePassword(UpdateStudentPasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill(['password' => $request->validated('password')])->save();

        return back()->with('status', 'Your password was changed.');
    }

    public function updateNotifications(UpdateNotificationPreferencesRequest $request): RedirectResponse
    {
        $submitted = $request->validated('email_preferences') ?? [];
        $preferences = [];
        foreach (array_keys(self::EMAIL_EVENTS) as $event) {
            $preferences[$event] = (bool) ($submitted[$event] ?? false);
        }

        $current = $request->user()->notification_preferences ?? [];
        $current['email'] = $preferences;
        $request->user()->forceFill(['notification_preferences' => $current])->save();

        return back()->with('status', 'Your email preferences were saved.');
    }

    public function destroy(DeleteStudentAccountRequest $request): RedirectResponse
    {
        $student = $request->user();
        $profile = $student->studentProfile;

        DB::transaction(function () use ($student, $profile): void {
            $student->savedTutors()->detach();
            $student->notifications()->delete();

            $enquiries = $student->enquiries()->get();
            foreach ($enquiries as $enquiry) {
                if ($enquiry->image_path) Storage::disk('local')->delete($enquiry->image_path);
                $enquiry->update(['message' => 'Request details removed.', 'image_path' => null]);
                $enquiry->statusLogs()->update(['actor_id' => null, 'note' => null]);
            }

            $student->bookings()->update(['meeting_link' => null]);
            $student->reviews()->update(['comment' => null]);
            DB::table('status_logs')->where('actor_id', $student->id)->update(['actor_id' => null]);
            DB::table('audit_logs')->where('actor_id', $student->id)->update(['actor_id' => null, 'ip' => null, 'meta' => null]);

            if ($profile) {
                $profile->update([
                    'date_of_birth' => null, 'class_level_id' => null, 'board_id' => null, 'stream_id' => null, 'locality_id' => null,
                    'parent_name' => null, 'parent_phone' => null, 'consent_at' => null,
                ]);
            }

            if ($student->avatar_path) Storage::disk('public')->delete($student->avatar_path);
            $student->forceFill([
                'name' => 'Deleted Student',
                'email' => 'deleted+'.$student->id.'@deleted.invalid',
                'phone' => null,
                'avatar_path' => null,
                'status' => 'deleted',
                'notification_preferences' => [],
                'remember_token' => Str::random(60),
            ])->save();
        });

        $pending = $request->session()->pull('student.pending_enquiry', []);
        if (! empty($pending['image_path'])) Storage::disk('local')->delete($pending['image_path']);

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Your account details were anonymized. Session records remain without personal details.');
    }
}
