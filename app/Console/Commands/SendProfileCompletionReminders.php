<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\ProfileCompletionReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendProfileCompletionReminders extends Command
{
    protected $signature = 'idelta:send-profile-reminders';
    protected $description = 'Email active students and mentors who still need to complete their profiles';

    public function handle(): int
    {
        $cutoff = now()->subDays(7);
        $sent = 0;

        User::query()
            ->whereIn('role', [UserRole::Student->value, UserRole::Tutor->value])
            ->where('status', 'active')->whereNotNull('email_verified_at')
            ->where(fn ($query) => $query->whereNull('profile_reminder_sent_at')->orWhere('profile_reminder_sent_at', '<=', $cutoff))
            ->with(['studentProfile.classLevel', 'tutorProfile.subjects', 'tutorProfile.localities', 'tutorProfile.rates'])
            ->chunkById(100, function ($users) use (&$sent): void {
                foreach ($users as $user) {
                    [$role, $missing] = $user->role === UserRole::Student
                        ? ['student', $this->missingStudentDetails($user)]
                        : ['mentor', $this->missingMentorDetails($user)];

                    if (! $missing) continue;
                    $url = $role === 'student' ? route('student.profile') : route('tutor.profile');

                    try {
                        $user->notify(new ProfileCompletionReminder($role, $missing, $url));
                        $user->forceFill(['profile_reminder_sent_at' => now()])->save();
                        $sent++;
                    } catch (Throwable $exception) {
                        Log::warning('Profile completion reminder failed to send.', [
                            'user_id' => $user->id,
                            'role' => $role,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });

        $this->info("Sent {$sent} profile completion reminder(s).");

        return self::SUCCESS;
    }

    private function missingStudentDetails(User $user): array
    {
        $profile = $user->studentProfile;
        $missing = [];
        if (! $profile?->date_of_birth) $missing[] = 'Date of birth';
        if (! $profile?->class_level_id) $missing[] = 'Class or study level';
        if ($profile?->classLevel?->group === 'school' && ! $profile?->board_id) $missing[] = 'School board';
        if ($profile?->classLevel?->has_streams && ! $profile?->stream_id) $missing[] = 'School stream';
        if (! $profile?->locality_id) $missing[] = 'Your area';

        if ($profile?->date_of_birth?->gt(now()->subYears(18))
            && (! $profile->parent_name || ! $profile->parent_phone || ! $profile->consent_at)) {
            $missing[] = 'Parent or guardian details and consent';
        }

        return $missing;
    }

    private function missingMentorDetails(User $user): array
    {
        $profile = $user->tutorProfile;
        $missing = [];
        if (! $profile) return ['Mentor profile details'];
        if (blank($profile->headline)) $missing[] = 'Profile headline';
        if (blank($profile->qualification)) $missing[] = 'Qualification';
        if (blank($profile->about)) $missing[] = 'Teaching description';
        if ($profile->subjects->isEmpty()) $missing[] = 'At least one subject and class';
        $modes = $profile->modes ?? [];
        if (in_array('online', $modes, true) && $profile->rates->where('fee_inr', '>', 0)->isEmpty() && $profile->fee_per_minute === null) {
            $missing[] = 'Online session fee';
        }
        if (in_array('home', $modes, true) && (int) $profile->fee_home_monthly < 1) $missing[] = 'Monthly home tuition fee';
        if (in_array('home', $modes, true) && $profile->localities->isEmpty()) $missing[] = 'Home tuition service areas';

        return $missing;
    }
}
