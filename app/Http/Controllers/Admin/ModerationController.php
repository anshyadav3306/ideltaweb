<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DirectoryRequest;
use App\Http\Requests\Admin\ReviewDecisionRequest;
use App\Models\ContactMessage;
use App\Models\Review;
use App\Models\TutorProfile;
use App\Notifications\PanelNotice;
use App\Support\AdminActivity;
use App\Support\AdminDirectory;
use App\Support\TransactionalNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function reviews(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $statuses = ['pending', 'approved', 'rejected'];
        $query = Review::with(['student', 'tutor.user'])->latest();

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->whereHas('student', fn ($users) => $users->where('name', 'like', "%{$search}%"));
        }

        return AdminDirectory::page(
            'Reviews', 'Review student feedback before it appears publicly.', 'admin.reviews',
            $query->paginate(15),
            fn ($review) => [
                'title' => $review->student?->name ?? 'Student',
                'subtitle' => ($review->tutor?->user?->name ?? 'Mentor').' · '.$review->created_at?->format('j M Y'),
                'status' => $review->status,
                'url' => route('admin.reviews.show', $review),
            ],
            $filters, $statuses,
        );
    }

    public function showReview(Review $review): View
    {
        $review->load(['student', 'tutor.user']);

        return view('panels.admin.review', compact('review'));
    }

    public function review(ReviewDecisionRequest $request, Review $review): RedirectResponse
    {
        $status = $request->validated('status');

        DB::transaction(function () use ($review, $status): void {
            $locked = Review::whereKey($review->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'This review has already been processed.']);
            }

            $locked->update(['status' => $status]);
            $approved = Review::where('tutor_profile_id', $locked->tutor_profile_id)->where('status', 'approved');
            TutorProfile::whereKey($locked->tutor_profile_id)->update([
                'rating_count' => (clone $approved)->count(),
                'rating_avg' => round((float) ($approved->avg('rating_overall') ?? 0), 1),
            ]);
            AdminActivity::record('review.moderated', $locked, ['status' => $status]);
        });

        $review->load(['student', 'tutor.user']);
        if ($review->student) {
            TransactionalNotifier::send($review->student, new PanelNotice(
                'Your review was moderated',
                'Your submitted review has been '.$status.'.',
                route('student.sessions.index', ['tab' => 'past']),
                'review_updates',
            ));
        }
        if ($status === 'approved' && $review->tutor?->user) {
            TransactionalNotifier::send($review->tutor->user, new PanelNotice(
                'A student review was approved',
                'An approved review is now visible on your public mentor profile.',
                route('mentors.show', $review->tutor->slug),
                'review_updates',
            ));
        }

        return back()->with('status', 'Review decision saved.');
    }

    public function messages(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $statuses = ['new', 'resolved'];
        $query = ContactMessage::latest();

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(fn ($items) => $items->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%"));
        }

        return AdminDirectory::page(
            'Contact messages', 'Read and resolve messages from the contact form.', 'admin.messages',
            $query->paginate(15),
            fn ($message) => [
                'title' => $message->name,
                'subtitle' => ($message->email ?: $message->phone).' · '.$message->created_at?->format('j M Y'),
                'status' => $message->status,
                'url' => route('admin.messages.show', $message),
            ],
            $filters, $statuses,
        );
    }

    public function showMessage(ContactMessage $message): View
    {
        return view('panels.admin.message', compact('message'));
    }

    public function resolve(ContactMessage $message): RedirectResponse
    {
        DB::transaction(function () use ($message): void {
            $message->update(['status' => 'resolved']);
            AdminActivity::record('contact_message.resolved', $message);
        });

        return back()->with('status', 'Message marked as resolved.');
    }
}
