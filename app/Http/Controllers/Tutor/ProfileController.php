<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\UpdateMentorProfileRequest;
use App\Http\Requests\Tutor\UpdateAvailabilityRequest;
use App\Models\Board;
use App\Models\ClassLevel;
use App\Models\Locality;
use App\Models\Subject;
use App\Models\Stream;
use App\Support\SchoolSubjectCatalogue;
use App\Support\TeachingLanguages;
use App\Support\DirectoryLookups;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function updateAvailability(UpdateAvailabilityRequest $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile, 404);
        if ($profile->verification_status === 'pending') {
            throw ValidationException::withMessages(['availability' => 'Your profile is under review. Try again after the review is complete.']);
        }

        $data = $request->validated();
        DB::transaction(function () use ($profile, $data): void {
            DB::table('tutor_availability')->where('tutor_profile_id', $profile->id)->delete();
            $rows = collect($data['availability'] ?? [])
                ->filter(fn ($slot) => is_array($slot) && filter_var($slot['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN))
                ->map(fn ($slot, $weekday) => [
                    'tutor_profile_id' => $profile->id,
                    'weekday' => (int) $weekday,
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                    'mode' => 'any',
                ])->values()->all();
            if ($rows) DB::table('tutor_availability')->insert($rows);
        });

        return back()->with('status', 'Weekly availability saved. No admin approval is needed.');
    }

    public function edit(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile, 404);

        $profile->load(['subjects', 'rates', 'localities', 'documents']);
        $storedAvailability = DB::table('tutor_availability')->where('tutor_profile_id', $profile->id)->get()->keyBy('weekday');
        $subjectRows = old('subjects', $profile->subjects->map(fn ($subject, $index) => [
            'key' => 'saved-'.$index,
            'subject_id' => $subject->id,
            'class_level_id' => $subject->pivot->class_level_id,
            'board_id' => $subject->pivot->board_id,
            'stream_id' => $subject->pivot->stream_id,
        ])->values()->all());

        $subjectRows = collect($subjectRows)->map(fn ($row, $index) => is_array($row)
            ? [...$row, 'key' => $row['key'] ?? 'old-'.$index]
            : ['key' => 'old-'.$index, 'subject_id' => '', 'class_level_id' => '', 'board_id' => '', 'stream_id' => ''])
            ->values()->all();

        if (empty($subjectRows)) {
            $subjectRows = [['subject_id' => '', 'class_level_id' => '', 'board_id' => '', 'stream_id' => '']];
        }

        return view('panels.tutor.profile', [
            'profile' => $profile,
            'subjectRows' => $subjectRows,
            'selectedClassIds' => collect($subjectRows)->pluck('class_level_id')->filter()->map(fn ($id) => (string) $id)->unique()->values(),
            'subjects' => DirectoryLookups::subjects(),
            'classLevels' => DirectoryLookups::classes(),
            'boards' => DirectoryLookups::boards(),
            'streams' => DirectoryLookups::streams(),
            'subjectOptions' => SchoolSubjectCatalogue::options(),
            'localities' => DirectoryLookups::localities(),
            'selectedLocalities' => old('locality_ids', $profile->localities->modelKeys()),
            'modes' => old('modes', $profile->modes ?? []),
            'languageOptions' => TeachingLanguages::withExisting($profile->languages ?? []),
            'selectedLanguages' => old('languages', $profile->languages ?? []),
            'availability' => old('availability', collect(range(1, 7))->mapWithKeys(fn ($day) => [
                $day => [
                    'enabled' => isset($storedAvailability[$day]),
                    'start_time' => isset($storedAvailability[$day]) ? substr($storedAvailability[$day]->start_time, 0, 5) : '',
                    'end_time' => isset($storedAvailability[$day]) ? substr($storedAvailability[$day]->end_time, 0, 5) : '',
                ],
            ])->all()),
        ]);
    }

    public function update(UpdateMentorProfileRequest $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile, 404);
        $data = $request->validated();
        $wasApproved = $profile->verification_status === 'approved';
        $user = $request->user();

        DB::transaction(function () use ($profile, $data): void {
            $lockedProfile = $profile->newQuery()->whereKey($profile->id)->lockForUpdate()->firstOrFail();
            if ($lockedProfile->verification_status === 'pending') {
                throw ValidationException::withMessages(['profile' => 'Your application is under review. You can edit it after the review is complete.']);
            }

            $lockedProfile->fill([
                'headline' => $data['headline'] ?? null,
                'about' => $data['about'] ?? null,
                'qualification' => $data['qualification'] ?? null,
                'experience_years' => $data['experience_years'],
                'fee_home_monthly' => $data['fee_home_monthly'] ?? null,
                'fee_per_minute' => ! in_array('online', $data['modes'], true) ? null
                    : (array_key_exists('fee_per_minute', $data) ? $data['fee_per_minute']
                        : (array_key_exists('rates', $data) ? null : $lockedProfile->fee_per_minute)),
                'languages' => array_key_exists('languages', $data)
                    ? collect($data['languages'] ?? [])->filter()->map(fn ($language) => mb_strtolower(trim($language)))->filter()->unique()->values()->all()
                    : $lockedProfile->languages,
                'modes' => array_values(array_unique($data['modes'])),
                'verification_status' => 'draft',
            ])->save();

            DB::table('tutor_subjects')->where('tutor_profile_id', $lockedProfile->id)->delete();
            $subjectRows = collect($data['subjects'] ?? [])
                ->filter(fn ($row) => filled($row['subject_id'] ?? null) && filled($row['class_level_id'] ?? null))
                ->map(fn ($row) => [
                    'tutor_profile_id' => $lockedProfile->id,
                    'subject_id' => $row['subject_id'],
                    'class_level_id' => $row['class_level_id'],
                    'board_id' => filled($row['board_id'] ?? null) ? $row['board_id'] : null,
                    'stream_id' => filled($row['stream_id'] ?? null) ? $row['stream_id'] : null,
                ])->values()->all();
            if ($subjectRows) DB::table('tutor_subjects')->insert($subjectRows);

            $lockedProfile->localities()->sync($data['locality_ids'] ?? []);

            $rates = $data['rates'] ?? [];
            if (! empty($data['fee_per_minute'])) {
                $rates = collect([15, 30, 60])->mapWithKeys(fn ($minutes) => [$minutes => (int) round($minutes * $data['fee_per_minute'])])->all();
            }
            if (! array_key_exists('rates', $data) && empty($data['fee_per_minute']) && $profile->fee_per_minute === null) {
                $rates = DB::table('tutor_rates')->where('tutor_profile_id', $lockedProfile->id)
                    ->pluck('fee_inr', 'duration_minutes')->all();
            }
            if (! in_array('online', $data['modes'], true)) $rates = [];
            DB::table('tutor_rates')->where('tutor_profile_id', $lockedProfile->id)->delete();
            $rateRows = collect($rates)
                ->filter(fn ($fee) => filled($fee))
                ->map(fn ($fee, $duration) => [
                    'tutor_profile_id' => $lockedProfile->id,
                    'duration_minutes' => (int) $duration,
                    'fee_inr' => (int) $fee,
                ])->values()->all();
            if ($rateRows) DB::table('tutor_rates')->insert($rateRows);

            DB::table('tutor_availability')->where('tutor_profile_id', $lockedProfile->id)->delete();
            $availabilityRows = collect($data['availability'] ?? [])
                ->filter(fn ($slot) => is_array($slot) && filter_var($slot['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN))
                ->map(fn ($slot, $weekday) => [
                    'tutor_profile_id' => $lockedProfile->id,
                    'weekday' => (int) $weekday,
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                    'mode' => 'any',
                ])->values()->all();
            if ($availabilityRows) DB::table('tutor_availability')->insert($availabilityRows);
        });

        if ($request->boolean('submit_for_review')) {
            return app(SubmitProfileController::class)->submit($request);
        }

        return back()->with('status', $wasApproved
            ? 'Profile changes saved. Your profile is hidden from new students until you submit it and it is approved again.'
            : 'Mentor profile saved as a draft. Submit it for review when your profile and documents are ready.');
    }
}
