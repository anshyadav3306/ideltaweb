<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreReviewRequest;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Booking $booking): View
    {
        $this->authorize('review', $booking);
        $booking->load('tutor.user');

        return view('student.reviews.create', compact('booking'));
    }

    public function store(StoreReviewRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('review', $booking);

        Review::create([
            ...$request->validated(),
            'booking_id' => $booking->id,
            'student_id' => $request->user()->id,
            'tutor_profile_id' => $booking->tutor_profile_id,
            'status' => 'pending',
        ]);

        return redirect()->route('student.sessions.index', ['tab' => 'past'])->with('status', 'Thank you. Your review will be visible after it is approved.');
    }
}
