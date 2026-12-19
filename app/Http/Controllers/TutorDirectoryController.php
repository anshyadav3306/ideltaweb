<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use App\Models\Locality;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TutorDirectoryController extends Controller
{
    public function show(string $slug): View
    {
        $tutor = TutorProfile::query()
            ->where('slug', $slug)
            ->where('verification_status', 'approved')
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))
            ->with(['user', 'localities', 'rates'])
            ->firstOrFail();

        $teachingAssignments = DB::table('tutor_subjects')
            ->join('subjects', 'subjects.id', '=', 'tutor_subjects.subject_id')
            ->join('class_levels', 'class_levels.id', '=', 'tutor_subjects.class_level_id')
            ->leftJoin('boards', 'boards.id', '=', 'tutor_subjects.board_id')
            ->where('tutor_subjects.tutor_profile_id', $tutor->id)
            ->orderBy('subjects.name')->orderBy('class_levels.sort')->get([
                'subjects.name as subject_name', 'class_levels.name as class_name', 'boards.name as board_name',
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
            'subject' => ['nullable', 'integer', 'exists:subjects,id'],
            'class' => ['nullable', 'integer', 'exists:class_levels,id'],
            'locality' => ['nullable', 'integer', 'exists:localities,id'],
            'mode' => ['nullable', 'in:home,online'],
        ]);

        $base = TutorProfile::query()
            ->where('verification_status', 'approved')
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active')->whereNotNull('email_verified_at'));

        $tutors = (clone $base)
            ->with(['user', 'subjects', 'localities', 'rates'])
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('headline', 'like', "%{$term}%")
                        ->orWhere('qualification', 'like', "%{$term}%")
                        ->orWhereHas('subjects', fn (Builder $subjects) => $subjects->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('localities', fn (Builder $areas) => $areas->where('name', 'like', "%{$term}%"));
                });
            })
            ->when(($filters['subject'] ?? null) && ($filters['class'] ?? null), fn (Builder $query) => $query->whereHas('subjects', fn (Builder $subjects) => $subjects->whereKey($filters['subject'])->wherePivot('class_level_id', $filters['class'])))
            ->when(($filters['subject'] ?? null) && ! ($filters['class'] ?? null), fn (Builder $query) => $query->whereHas('subjects', fn (Builder $subjects) => $subjects->whereKey($filters['subject'])))
            ->when(! ($filters['subject'] ?? null) && ($filters['class'] ?? null), fn (Builder $query) => $query->whereHas('subjects', fn (Builder $subjects) => $subjects->wherePivot('class_level_id', $filters['class'])))
            ->when($filters['locality'] ?? null, fn (Builder $query, int $id) => $query->whereHas('localities', fn (Builder $areas) => $areas->whereKey($id)))
            ->when($filters['mode'] ?? null, fn (Builder $query, string $mode) => $query->whereJsonContains('modes', $mode))
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $approvedIds = (clone $base)->select('id');
        $subjectIds = DB::table('tutor_subjects')->whereIn('tutor_profile_id', $approvedIds)->distinct()->pluck('subject_id');
        $classIds = DB::table('tutor_subjects')->whereIn('tutor_profile_id', $approvedIds)->distinct()->pluck('class_level_id');
        $localityIds = DB::table('tutor_localities')->whereIn('tutor_profile_id', $approvedIds)->distinct()->pluck('locality_id');

        $subjects = Subject::query()->whereIn('id', $subjectIds)->orderBy('name')->get();
        $classes = ClassLevel::query()->whereIn('id', $classIds)->orderBy('sort')->get();
        $localities = Locality::query()->where('active', true)->whereIn('id', $localityIds)->orderBy('name')->get();
        $savedTutorIds = $request->user()?->savedTutors()->pluck('tutor_profiles.id')->all() ?? [];

        return view('tutors.index', compact('tutors', 'subjects', 'classes', 'localities', 'filters', 'savedTutorIds'));
    }
}
