<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\PanelNotice;
use App\Support\TransactionalNotifier;
use App\Support\SchoolSubjectCatalogue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SubmitProfileController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $profileId = $request->user()->tutorProfile?->id;
        abort_unless($profileId, 404);

        DB::transaction(function () use ($request, $profileId): void {
            $profile = TutorProfile::query()->whereKey($profileId)->lockForUpdate()->firstOrFail();
            if ($profile->verification_status === 'pending') {
                throw ValidationException::withMessages(['profile' => 'Your application is already under review.']);
            }
            if ($profile->verification_status === 'approved') {
                throw ValidationException::withMessages(['profile' => 'Your profile is already approved.']);
            }

            $profile->load(['subjects', 'localities', 'rates', 'documents']);
            $errors = [];
            if (! $request->user()->hasVerifiedEmail()) $errors[] = 'Verify your email before submitting your profile.';
            if (blank($profile->headline)) $errors[] = 'Add a profile headline.';
            if (blank($profile->qualification)) $errors[] = 'Add your qualification.';
            if (blank($profile->about)) $errors[] = 'Add a short description of your teaching.';
            if ($profile->subjects->isEmpty()) $errors[] = 'Add at least one subject and class level.';
            foreach ($profile->subjects as $subject) {
                $assignment = $subject->pivot;
                if (! SchoolSubjectCatalogue::offers($subject->id, $assignment->class_level_id, $assignment->board_id, $assignment->stream_id)) {
                    $errors[] = 'Update your subject choices with the correct board and stream before submitting.';
                    break;
                }
            }

            $modes = $profile->modes ?? [];
            if (in_array('home', $modes, true) && ($profile->fee_home_monthly < 1 || $profile->localities->isEmpty())) {
                $errors[] = 'For home tuition, add a monthly fee and at least one service area.';
            }
            if (in_array('online', $modes, true) && ! $profile->rates->contains(fn ($rate) => $rate->fee_inr > 0)) {
                $errors[] = 'For online sessions, add at least one session fee.';
            }

            foreach (['identity_document', 'qualification_document'] as $requiredType) {
                $document = $profile->documents->firstWhere('type', $requiredType);
                if (! $document || $document->status === 'rejected' || ! Storage::disk('local')->exists($document->file_path)) {
                    $errors[] = 'Upload or replace your identity and qualification documents before submitting.';
                    break;
                }
            }

            if ($errors) throw ValidationException::withMessages(['profile' => $errors]);

            $profile->update(['verification_status' => 'pending', 'rejection_reason' => null]);
            $admins = User::query()->whereIn('role', ['admin', 'staff'])->where('status', 'active')->get();
            foreach ($admins as $admin) {
                TransactionalNotifier::send($admin, new PanelNotice(
                    'Mentor profile submitted',
                    'A mentor submitted a profile for review.',
                    route('admin.mentors.show', $profile),
                ));
            }
        });

        return redirect()->route('tutor.profile')->with('status', 'Your profile was submitted for review. We will notify you when its status changes.');
    }
}
