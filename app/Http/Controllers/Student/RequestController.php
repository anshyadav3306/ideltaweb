<?php

namespace App\Http\Controllers\Student;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreStudentEnquiryRequest;
use App\Models\ClassLevel;
use App\Models\Enquiry;
use App\Models\Locality;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\PanelNotice;
use App\Support\TransactionalNotifier;
use App\Support\RequestExpiry;
use App\Support\SchoolSubjectCatalogue;
use App\Support\DirectoryLookups;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RequestController extends Controller
{
    public function create(Request $request): View
    {
        $draft = $request->session()->get('student.pending_enquiry', []);
        $submissionToken = old('submission_token', $draft['submission_token'] ?? Str::uuid()->toString());
        $type = $request->query('type', $draft['type'] ?? 'home_tuition');
        if (! in_array($type, ['home_tuition', 'doubt', 'general', 'demo'], true)) $type = 'home_tuition';
        $tutor = null;

        if ($request->filled('tutor')) {
            $tutor = TutorProfile::query()->where('slug', $request->query('tutor'))
                ->where('verification_status', 'approved')->whereHas('user', fn ($user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))->with(['user', 'rates'])->first();
        } elseif (! empty($draft['tutor_profile_id'])) {
            $tutor = TutorProfile::query()->whereKey($draft['tutor_profile_id'])
                ->where('verification_status', 'approved')->whereHas('user', fn ($user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))->with(['user', 'rates'])->first();
        }
        $startNow = $request->boolean('start_now') && $type === 'demo' && (bool) $tutor?->is_live;

        $subjects = $tutor
            ? $tutor->subjects()->select('subjects.id', 'subjects.name')->distinct()->orderBy('subjects.name')->get()
            : DirectoryLookups::subjects();
        $classIds = $tutor ? DB::table('tutor_subjects')->where('tutor_profile_id', $tutor->id)->distinct()->pluck('class_level_id') : null;
        $classes = DirectoryLookups::classes();
        if ($classIds) $classes = $classes->whereIn('id', $classIds)->values();
        $localities = DirectoryLookups::localities();
        $boards = DirectoryLookups::boards();
        $streams = DirectoryLookups::streams();
        $subjectOptions = SchoolSubjectCatalogue::options();
        $profile = $request->user()?->studentProfile;
        $requestedMode = $type === 'home_tuition' ? 'home' : 'online';
        $mentors = TutorProfile::query()->select(['id', 'user_id', 'fee_per_minute', 'fee_home_monthly'])
            ->where('verification_status', 'approved')->whereHas('user', fn ($user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))
            ->whereJsonContains('modes', $requestedMode)
            ->with(['user:id,name', 'rates:id,tutor_profile_id,duration_minutes,fee_inr'])->orderBy('id')->get();
        $mentorRates = $mentors->mapWithKeys(fn (TutorProfile $mentor) => [
            $mentor->id => $mentor->rates->map(fn ($rate) => ['duration' => $rate->duration_minutes, 'fee' => $rate->fee_inr])->values(),
        ]);
        $mentorIds = collect($mentors->modelKeys())->push($tutor?->id)->filter()->unique()->values();
        $mentorOptions = DB::table('tutor_subjects')->whereIn('tutor_profile_id', $mentorIds)
            ->get(['tutor_profile_id', 'subject_id', 'class_level_id', 'board_id', 'stream_id'])->groupBy('tutor_profile_id');

        return view('student.requests.create', compact('draft', 'type', 'tutor', 'subjects', 'classes', 'boards', 'streams', 'subjectOptions', 'profile', 'localities', 'mentors', 'mentorRates', 'mentorOptions', 'submissionToken', 'startNow'));
    }

    public function store(StoreStudentEnquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $upload = $request->file('image');
        $user = $request->user();

        if (! $user) {
            $this->stashDraft($request, $data, $upload);

            return redirect()->route('register')->with('status', 'Your request is saved. Create or log in to a student account to send it.');
        }

        if ($user->role !== UserRole::Student) {
            return redirect()->route(match ($user->role?->value) {
                'tutor' => 'tutor.dashboard',
                'admin', 'staff' => 'admin.dashboard',
                default => 'home',
            })->with('status', 'Requests can be sent from a student account.');
        }

        if (! $user->hasVerifiedEmail()) {
            $this->stashDraft($request, $data, $upload);

            return redirect()->route('verification.notice')->with('status', 'Verify your email, then return to your saved request.');
        }

        $profile = $user->studentProfile;
        if (! $profile?->date_of_birth) {
            $this->stashDraft($request, $data, $upload);

            return redirect()->route('student.profile', ['tab' => 'personal'])
                ->withErrors(['date_of_birth' => 'Add your date of birth before sending a request.']);
        }

        if ($profile->date_of_birth->gt(now()->subYears(18)) && (! $profile->parent_name || ! $profile->parent_phone || ! $profile->consent_at)) {
            $this->stashDraft($request, $data, $upload);

            return redirect()->route('student.profile', ['tab' => 'parents'])
                ->withErrors(['parent_name' => 'Parent or guardian details and consent are required before your first request.']);
        }

        $existingDraft = $request->session()->get('student.pending_enquiry', []);
        $result = DB::transaction(function () use ($user, $data, $upload, $existingDraft): array {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $duplicate = $user->enquiries()->where('submission_token', $data['submission_token'])->first();
            if ($duplicate) return ['enquiry' => $duplicate, 'created' => false];

            $tutorId = $data['tutor_profile_id'] ?? null;
            if ($tutorId) {
                $openCount = $user->enquiries()->where('tutor_profile_id', $tutorId)
                    ->whereIn('status', ['new', 'awaiting_tutor'])->lockForUpdate()->count();

                if ($openCount >= 3) {
                    throw ValidationException::withMessages(['tutor_profile_id' => 'You already have 3 open requests with this mentor. Wait for a response before sending another.']);
                }
            }

            $tutor = $tutorId ? TutorProfile::query()->whereKey($tutorId)->with('user')->lockForUpdate()->first() : null;
            if ($tutorId && (! $tutor || $tutor->verification_status !== 'approved' || $tutor->user?->status !== 'active' || ! $tutor->user?->hasVerifiedEmail())) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'That mentor is not verified and accepting requests right now.']);
            }

            $requestedMode = $data['type'] === 'home_tuition' ? 'home' : 'online';
            if ($tutor && $tutor->modes && ! in_array($requestedMode, $tutor->modes, true)) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'That mentor does not currently offer the selected request mode.']);
            }

            if ($tutor && ! SchoolSubjectCatalogue::mentorTeaches($tutor->id, $data['subject_id'], $data['class_level_id'], $data['board_id'] ?? null, $data['stream_id'] ?? null)) {
                throw ValidationException::withMessages(['subject_id' => 'This mentor does not teach the selected subject, class, board and stream.']);
            }

            $imagePath = $this->storeImage($user, $upload, $existingDraft['image_path'] ?? null);

            $enquiry = Enquiry::create([
                'type' => $data['type'],
                'submission_token' => $data['submission_token'],
                'student_id' => $user->id,
                'tutor_profile_id' => $tutor?->id,
                'subject_id' => $data['subject_id'],
                'class_level_id' => $data['class_level_id'],
                'board_id' => $data['board_id'] ?? null,
                'stream_id' => $data['stream_id'] ?? null,
                'locality_id' => $data['locality_id'] ?? null,
                'preferred_mode' => $data['type'] === 'home_tuition' ? 'home' : 'online',
                'duration_minutes' => $data['duration_minutes'] ?? null,
                'preferred_day' => null,
                'preferred_weekdays' => $data['preferred_weekdays'],
                'preferred_time' => $data['preferred_time'],
                'message' => $data['message'],
                'image_path' => $imagePath,
                'status' => 'awaiting_tutor',
                'expires_at' => now()->addHours(RequestExpiry::hours()),
            ]);

            $enquiry->statusLogs()->create([
                'from_status' => null,
                'to_status' => 'awaiting_tutor',
                'actor_id' => $user->id,
                'note' => 'Request sent by student.',
            ]);

            $this->notifyRequestRecipients($enquiry);

            return ['enquiry' => $enquiry, 'created' => true];
        });

        $enquiry = $result['enquiry'];
        $request->session()->forget('student.pending_enquiry');

        return redirect()->route('student.requests.show', $enquiry)->with('status', $result['created'] ? 'Your request has been sent.' : 'This request was already sent.');
    }

    public function image(Request $request, Enquiry $enquiry)
    {
        $this->authorize('view', $enquiry);
        abort_unless($enquiry->image_path && Storage::disk('local')->exists($enquiry->image_path), 404);

        return Storage::disk('local')->response($enquiry->image_path, null, ['X-Content-Type-Options' => 'nosniff']);
    }

    private function stashDraft(StoreStudentEnquiryRequest $request, array $data, mixed $upload): void
    {
        $pending = $request->session()->get('student.pending_enquiry', []);
        $path = $pending['image_path'] ?? null;

        unset($data['image']);
        if ($upload) {
            if ($path) Storage::disk('local')->delete($path);
            $path = $upload->store('pending-enquiries/'.hash('sha256', $request->session()->getId()), 'local');
        }
        $request->session()->put('student.pending_enquiry', [...$data, 'image_path' => $path]);
    }

    private function storeImage(User $user, mixed $upload, ?string $pendingPath): ?string
    {
        if ($upload) return $upload->store('doubts/'.$user->id, 'local');
        if ($pendingPath && Storage::disk('local')->exists($pendingPath)) {
            $target = 'doubts/'.$user->id.'/'.Str::uuid().'.'.pathinfo($pendingPath, PATHINFO_EXTENSION);
            Storage::disk('local')->move($pendingPath, $target);
            return $target;
        }

        return null;
    }

    private function notifyRequestRecipients(Enquiry $enquiry): void
    {
        $recipients = collect();
        if ($enquiry->tutor_profile_id) {
            $mentor = $enquiry->tutor()->with('user')->first()?->user;
            if ($mentor) $recipients->push($mentor);
        }

        User::query()->whereIn('role', [UserRole::Admin->value, UserRole::Staff->value])->get()->each(fn ($admin) => $recipients->push($admin));
        $recipients->unique('id')->push($enquiry->student)->filter()->unique('id')->each(function (User $recipient) use ($enquiry): void {
            $recipientNotice = $recipient->id === $enquiry->student_id
                ? new PanelNotice('Request sent', 'Your request is waiting for a mentor response.', route('student.requests.show', $enquiry), 'request_updates')
                : new PanelNotice('New student request', 'A student sent a request that may match your tutoring subjects.', null, 'request_updates');

            TransactionalNotifier::send($recipient, $recipientNotice);
        });
    }
}
