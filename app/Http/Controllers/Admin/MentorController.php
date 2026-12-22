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
        $tutorProfile->load(['user', 'subjects', 'rates', 'documents', 'localities']);
        $assignments = DB::table('tutor_subjects')
            ->join('subjects', 'subjects.id', '=', 'tutor_subjects.subject_id')
            ->join('class_levels', 'class_levels.id', '=', 'tutor_subjects.class_level_id')
            ->leftJoin('boards', 'boards.id', '=', 'tutor_subjects.board_id')
            ->leftJoin('streams', 'streams.id', '=', 'tutor_subjects.stream_id')
            ->where('tutor_profile_id', $tutorProfile->id)
            ->orderBy('class_levels.sort')->orderBy('subjects.name')
            ->get(['subjects.name as subject', 'class_levels.name as class_level', 'boards.name as board', 'streams.name as stream']);
        $availability = DB::table('tutor_availability')->where('tutor_profile_id', $tutorProfile->id)
            ->orderBy('weekday')->get();

        return view('panels.admin.mentor', compact('tutorProfile', 'assignments', 'availability') + ['mentor' => $tutorProfile]);
    }

    public function document(TutorDocument $document): \Symfony\Component\HttpFoundation\Response
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);
        $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
        abort_unless(in_array($extension, ['pdf', 'jpg', 'jpeg', 'png'], true), 404);
        $contentType = match ($extension) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        };

        return response()->file(Storage::disk('local')->path($document->file_path), [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="mentor-verification-document.'.$extension.'"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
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

        $document->load('tutor.user');
        if ($document->tutor?->user) {
            TransactionalNotifier::send($document->tutor->user, new PanelNotice(
                'Verification document reviewed',
                'Your '.str($document->type)->replace('_', ' ')->lower().' was '.$status.'.',
                route('tutor.profile'),
            ));
        }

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
            $requiredDocumentsAreApproved = collect(['identity_document', 'qualification_document'])
                ->every(fn ($type) => $mentor->documents()->where('type', $type)->where('status', 'approved')->exists());
            if ($data['decision'] === 'approved' && (
                ! $mentor->user?->hasVerifiedEmail()
                || $mentor->user?->status !== 'active'
                || ! $requiredDocumentsAreApproved
                || $mentor->documents()->where('status', '!=', 'approved')->exists()
            )) {
                throw ValidationException::withMessages([
                    'decision' => 'Approval requires an active account, verified email, and approved documents.',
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
