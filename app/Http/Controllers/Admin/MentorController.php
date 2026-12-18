<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DirectoryRequest;
use App\Http\Requests\Admin\DocumentReviewRequest;
use App\Http\Requests\Admin\MentorDecisionRequest;
use App\Models\TutorDocument;
use App\Models\TutorProfile;
use App\Notifications\PanelNotice;
use App\Support\AdminActivity;
use App\Support\AdminDirectory;
use App\Support\TransactionalNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function index(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $statuses = ['draft', 'pending', 'approved', 'changes_requested', 'rejected'];
        $query = TutorProfile::with('user')->latest();

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('verification_status', $filters['status']);
        }
        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->whereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        return AdminDirectory::page(
            'Mentors', 'Review mentor profiles and applications.', 'admin.mentors.index',
            $query->paginate(15),
            fn ($mentor) => [
                'title' => $mentor->user?->name ?? 'Mentor',
                'subtitle' => $mentor->user?->email ?? '',
                'status' => $mentor->verification_status,
                'url' => route('admin.mentors.show', $mentor),
            ],
            $filters, $statuses,
        );
    }

    public function show(TutorProfile $tutorProfile): View
    {
        $tutorProfile->load(['user', 'subjects', 'rates', 'documents']);

        return view('panels.admin.mentor', ['mentor' => $tutorProfile]);
    }

    public function document(TutorDocument $document)
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->response($document->file_path);
    }

    public function reviewDocument(DocumentReviewRequest $request, TutorDocument $document): RedirectResponse
    {
        $status = $request->validated('status');
        DB::transaction(function () use ($document, $status): void {
            $locked = TutorDocument::whereKey($document->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'This document has already been reviewed.']);
            }
            $locked->update(['status' => $status]);
            AdminActivity::record('mentor_document.reviewed', $locked, ['status' => $status]);
        });

        return back()->with('status', 'Document review saved.');
    }

    public function decide(MentorDecisionRequest $request, TutorProfile $tutorProfile): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($tutorProfile, $data): void {
            $mentor = TutorProfile::whereKey($tutorProfile->id)->lockForUpdate()->firstOrFail();
            if (! in_array($mentor->verification_status, ['pending', 'changes_requested'], true)) {
                throw ValidationException::withMessages(['decision' => 'Only submitted applications can be reviewed.']);
            }
            if ($data['decision'] === 'approved' && (
                ! $mentor->user?->hasVerifiedEmail()
                || ! $mentor->documents()->exists()
                || $mentor->documents()->where('status', '!=', 'approved')->exists()
            )) {
                throw ValidationException::withMessages([
                    'decision' => 'Approval requires a verified email and approved documents.',
                ]);
            }

            $mentor->update(['verification_status' => $data['decision']]);
            $mentor->forceFill(['rejection_reason' => $data['reason'] ?? null])->save();
            AdminActivity::record('mentor.application_reviewed', $mentor, $data);

            if ($mentor->user) {
                TransactionalNotifier::send($mentor->user, new PanelNotice(
                    'Mentor application updated',
                    'Your application status is now '.str($data['decision'])->replace('_', ' ').'.'
                        .(! empty($data['reason']) ? ' Reason: '.$data['reason'] : ''),
                    route('tutor.profile'),
                ));
            }
        });

        return back()->with('status', 'Mentor application updated.');
    }
}
