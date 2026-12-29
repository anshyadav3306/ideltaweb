<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\Review;
use App\Models\TutorProfile;
use App\Models\RefundRequest;
use App\Models\Payment;
use App\Models\TutorDocument;
use App\Models\Booking;
use App\Models\SessionEvent;

class AdminAttention
{
    public function items(): array
    {
        $attributes = request()->attributes;
        if ($attributes->has('idelta.admin_attention')) return $attributes->get('idelta.admin_attention');

        $items = [
            ['label' => 'Open enquiries', 'count' => Enquiry::whereIn('status', ['new', 'awaiting_tutor'])->count(), 'route' => 'admin.requests', 'filters' => ['queue' => 'open']],
            ['label' => 'Mentor applications', 'count' => TutorProfile::where('verification_status', 'pending')->count(), 'route' => 'admin.mentors.index', 'filters' => ['status' => 'pending']],
            ['label' => 'Mentor documents to review', 'count' => TutorDocument::where('status', 'pending')->whereHas('tutor', fn ($mentors) => $mentors->where('verification_status', 'pending'))->count(), 'route' => 'admin.mentors.index', 'filters' => ['status' => 'pending']],
            ['label' => 'Reviews awaiting approval', 'count' => Review::where('status', 'pending')->count(), 'route' => 'admin.reviews', 'filters' => ['status' => 'pending']],
            ['label' => 'New contact messages', 'count' => ContactMessage::where('status', 'new')->count(), 'route' => 'admin.messages', 'filters' => ['status' => 'new']],
            ['label' => 'Refunds to review', 'count' => RefundRequest::where('status', 'pending')->count(), 'route' => 'admin.refunds', 'filters' => []],
            ['label' => 'Session issues to review', 'count' => SessionEvent::query()->where('event_type', 'issue_reported')->whereNotExists(function ($query): void {
                $query->selectRaw('1')->from('session_events as resolutions')->whereColumn('resolutions.booking_id', 'session_events.booking_id')->whereColumn('resolutions.occurrence_date', 'session_events.occurrence_date')->whereColumn('resolutions.id', '>', 'session_events.id')->where('resolutions.event_type', 'issue_resolved');
            })->count(), 'route' => 'admin.session-issues', 'filters' => []],
            ['label' => 'Mentor payouts to record', 'count' => Payment::where('status', 'paid')->whereHas('booking', fn ($bookings) => $bookings->where('status', 'completed'))->whereDoesntHave('payout')->whereDoesntHave('refundRequest', fn ($refunds) => $refunds->whereIn('status', ['pending', 'approved', 'refunded']))->count(), 'route' => 'admin.payments', 'filters' => []],
        ];
        $attributes->set('idelta.admin_attention', $items);
        return $items;
    }

    public function pending(): array
    {
        return array_values(array_filter($this->items(), fn ($item) => $item['count'] > 0));
    }
}
