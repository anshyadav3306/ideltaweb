<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentsController extends Controller
{
    public function index(Request $request): View
    {
        $profileId = $request->user()->tutorProfile?->id;
        $payments = Payment::query()
            ->where('tutor_profile_id', $profileId ?? 0)
            ->with(['student', 'booking.enquiry.subject', 'payout'])
            ->latest()
            ->paginate(15);

        $paidAmount = Payment::query()
            ->where('tutor_profile_id', $profileId ?? 0)
            ->where('status', 'paid')
            ->sum('amount_minor');

        $inProgressAmount = Payment::query()
            ->where('tutor_profile_id', $profileId ?? 0)
            ->whereIn('status', ['created', 'authorized'])
            ->sum('amount_minor');

        return view('panels.tutor.payments', compact('payments', 'paidAmount', 'inProgressAmount'));
    }
}
