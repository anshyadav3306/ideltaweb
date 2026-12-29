<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use App\Models\Board;
use App\Models\Stream;
use App\Models\Locality;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Support\MentorSearchInterpreter;
use App\Support\TeachingLanguages;
use App\Support\DirectoryLookups;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TutorDirectoryController extends Controller
{
    public function bookSession(string $slug)
    {
        $mentor = TutorProfile::query()->where('slug', $slug)->where('verification_status', 'approved')
            ->whereJsonContains('modes', 'online')
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))
            ->firstOrFail();

        if (auth()->user()?->role?->value !== 'student') {
            return redirect()->route('home')->with('status', 'Book a session using a student account.');
        }

        return redirect()->route('request.create', ['type' => 'demo', 'tutor' => $mentor->slug]);
    }

    public function startSession(string $slug)
    {
        $mentor = TutorProfile::query()->where('slug', $slug)->where('verification_status', 'approved')
            ->where('is_live', true)->whereJsonContains('modes', 'online')
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))
            ->first();

        if (! $mentor) {
            return redirect()->route('mentors.show', $slug)->with('status', 'This mentor is not live right now. You can still book a session.');
        }

        if (auth()->user()?->role?->value !== 'student') {
            return redirect()->route('home')->with('status', 'Start a session using a student account.');
        }

        return redirect()->route('request.create', ['type' => 'demo', 'tutor' => $mentor->slug, 'start_now' => 1]);
    }

    public function show(string $slug): View
    {
        $tutor = TutorProfile::query()
            ->where('slug', $slug)
            ->where('verification_status', 'approved')
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))
            ->with(['user', 'localities', 'rates', 'documents' => fn ($documents) => $documents
                ->whereIn('type', ['identity_document', 'qualification_document'])->where('status', 'approved')
                ->select(['id', 'tutor_profile_id', 'type', 'status'])])
            ->firstOrFail();

        $teachingAssignments = DB::table('tutor_subjects')
            ->join('subjects', 'subjects.id', '=', 'tutor_subjects.subject_id')
            ->join('class_levels', 'class_levels.id', '=', 'tutor_subjects.class_level_id')
            ->leftJoin('boards', 'boards.id', '=', 'tutor_subjects.board_id')
            ->leftJoin('streams', 'streams.id', '=', 'tutor_subjects.stream_id')
            ->where('tutor_subjects.tutor_profile_id', $tutor->id)
            ->orderBy('subjects.name')->orderBy('class_levels.sort')->get([
                'subjects.name as subject_name', 'class_levels.name as class_name', 'boards.name as board_name', 'streams.name as stream_name',
            ]);

        $availability = DB::table('tutor_availability')->where('tutor_profile_id', $tutor->id)
            ->orderBy('weekday')->orderBy('start_time')->get();
        $reviews = $tutor->reviews()->where('status', 'approved')->latest()->paginate(5);
        $averageRating = $tutor->reviews()->where('status', 'approved')->avg('rating_overall');
        $saved = auth()->user()?->role?->value === 'student'
            && auth()->user()->savedTutors()->whereKey($tutor->id)->exists();

        return view('tutors.show', compact('tutor', 'teachingAssignments', 'availability', 'reviews', 'averageRating', 'saved'));
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'natural' => ['nullable', 'string', 'max:200'],
            'subject' => ['nullable', 'integer', 'exists:subjects,id'],
            'class' => ['nullable', 'integer', 'exists:class_levels,id'],
            'board' => ['nullable', 'integer', 'exists:boards,id'],
            'stream' => ['nullable', 'integer', 'exists:streams,id'],
            'locality' => ['nullable', 'integer', 'exists:localities,id'],
            'mode' => ['nullable', 'in:home,online'],
            'language' => ['nullable', 'string', 'max:50'],
            'max_rate' => ['nullable', 'numeric', 'between:1,16000'],
            'experience' => ['nullable', 'integer', 'between:0,60'],
        ]);

        $interpretation = ! empty($filters['natural'])
            ? MentorSearchInterpreter::interpret($filters['natural'])
            : ['filters' => [], 'details' => [], 'budget' => null];
        $filters = array_merge($interpretation['filters'], $filters);
        $budget = $interpretation['budget'];

        $base = TutorProfile::query()
            ->where('verification_status', 'approved')
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active')->whereNotNull('email_verified_at'));

        $tutors = (clone $base)
            ->with(['user', 'subjects', 'localities', 'rates', 'documents' => fn ($documents) => $documents
                ->whereIn('type', ['identity_document', 'qualification_document'])->where('status', 'approved')
                ->select(['id', 'tutor_profile_id', 'type', 'status'])])
            ->when(! empty($filters['natural']) && empty($interpretation['details']), fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->when($budget, function (Builder $query) use ($budget): void {
                if ($budget['monthly']) {
                    $query->whereNotNull('fee_home_monthly')->where('fee_home_monthly', $budget['operator'], $budget['amount'])
                        ->whereJsonContains('modes', 'home');
                } else {
                    $query->whereJsonContains('modes', 'online')
                        ->whereHas('rates', fn ($rates) => $rates->where('fee_inr', $budget['operator'], $budget['amount'])
                            ->when($budget['duration'], fn ($rates, $duration) => $rates->where('duration_minutes', $duration)));
                }
            })
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('headline', 'like', "%{$term}%")
                        ->orWhere('qualification', 'like', "%{$term}%")
                        ->orWhereHas('subjects', fn (Builder $subjects) => SubjectSearch::apply($subjects, $term))
                        ->orWhereHas('localities', fn (Builder $areas) => $areas->where('name', 'like', "%{$term}%"));
                });
            })
            ->when(array_filter(array_intersect_key($filters, array_flip(['subject', 'class', 'board', 'stream']))), function (Builder $query) use ($filters): void {
                $query->whereHas('subjects', function (Builder $subjects) use ($filters): void {
                    if ($filters['subject'] ?? null) $subjects->where('subjects.id', $filters['subject']);
                    foreach (['class' => 'class_level_id', 'board' => 'board_id'] as $filter => $column) {
                        if ($filters[$filter] ?? null) $subjects->where('tutor_subjects.'.$column, $filters[$filter]);
                    }
                    if ($filters['stream'] ?? null) {
                        $subjects->where(fn ($q) => $q->where('tutor_subjects.stream_id', $filters['stream'])
                            ->orWhere(function ($q) use ($filters) {
                                $q->whereNull('tutor_subjects.stream_id')->whereExists(function ($catalogue) use ($filters) {
                                    $catalogue->selectRaw('1')->from('subject_class')
                                        ->whereColumn('subject_class.subject_id', 'tutor_subjects.subject_id')
                                        ->whereColumn('subject_class.class_level_id', 'tutor_subjects.class_level_id')
                                        ->whereColumn('subject_class.board_id', 'tutor_subjects.board_id')
                                        ->where(fn ($q) => $q->whereNull('subject_class.stream_id')->orWhere('subject_class.stream_id', $filters['stream']))
                                        ->whereExists(fn ($q) => $q->selectRaw('1')->from('subject_class as streams_for_class')
                                            ->whereColumn('streams_for_class.class_level_id', 'subject_class.class_level_id')
                                            ->whereColumn('streams_for_class.board_id', 'subject_class.board_id')
                                            ->where('streams_for_class.stream_id', $filters['stream']));
                                });
                            }));
                    }
                });
            })
            ->when($filters['locality'] ?? null, fn (Builder $query, int $id) => $query->whereHas('localities', fn (Builder $areas) => $areas->whereKey($id)))
            ->when($filters['mode'] ?? null, fn (Builder $query, string $mode) => $query->whereJsonContains('modes', $mode))
            ->when($filters['language'] ?? null, fn (Builder $query, string $language) => $query->whereJsonContains('languages', mb_strtolower($language)))
            ->when($filters['experience'] ?? null, fn (Builder $query, $years) => $query->where('experience_years', '>=', $years))
            ->when($filters['max_rate'] ?? null, function (Builder $query, $rate): void {
                $query->whereJsonContains('modes', 'online')->where(function ($q) use ($rate) {
                    $q->where('fee_per_minute', '<=', $rate)->orWhere(function ($legacy) use ($rate) {
                        $legacy->whereNull('fee_per_minute')->whereHas('rates', fn ($rates) =>
                            $rates->where('duration_minutes', '>', 0)->whereRaw('fee_inr <= ? * duration_minutes', [$rate]));
                    });
                });
            })
            ->orderByDesc('is_live')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        // Keep filter choices available even before mentors have joined.
        $subjects = DirectoryLookups::subjects();
        $classes = DirectoryLookups::classes();
        $localities = DirectoryLookups::localities();
        $boards = DirectoryLookups::boards();
        $streams = DirectoryLookups::streams();
        $listedLanguages = (clone $base)->whereNotNull('languages')->pluck('languages')
            ->flatMap(fn ($value) => is_array($value) ? $value : (json_decode($value, true) ?? []))
            ->filter()->unique()->values()->all();
        $languages = collect(array_keys(TeachingLanguages::withExisting($listedLanguages)));
        $savedTutorIds = $request->user()?->savedTutors()->pluck('tutor_profiles.id')->all() ?? [];

        return view('tutors.index', compact('tutors', 'subjects', 'classes', 'boards', 'streams', 'localities', 'languages', 'filters', 'savedTutorIds', 'interpretation', 'budget'));
    }
}
