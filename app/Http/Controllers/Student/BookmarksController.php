<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarksController extends Controller
{
    public function index(Request $request): View
    {
        $mentors = $request->user()->savedTutors()->where('verification_status', 'approved')
            ->whereHas('user', fn ($query) => $query->where('status', 'active')->whereNotNull('email_verified_at'))
            ->with(['user', 'subjects', 'rates'])->orderByPivot('created_at', 'desc')->paginate(12);

        return view('student.bookmarks.index', compact('mentors'));
    }

    public function store(Request $request, TutorProfile $tutor): RedirectResponse
    {
        $this->authorize('save', $tutor);
        $request->user()->savedTutors()->syncWithoutDetaching([$tutor->id]);

        return back()->with('status', 'Mentor saved.');
    }

    public function destroy(Request $request, TutorProfile $tutor): RedirectResponse
    {
        $this->authorize('unsave', $tutor);
        $request->user()->savedTutors()->detach($tutor->id);

        return back()->with('status', 'Mentor removed from bookmarks.');
    }
}
