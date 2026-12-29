<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\SessionEvent;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SessionEvidence
{
    public static function payoutReady(Booking $booking): bool
    {
        if ($booking->status !== 'completed') return false;
        foreach (self::dates($booking) as $date) if (self::hasUnresolvedIssue($booking, $date)) return false;
        return true;
    }

    public static function dates(Booking $booking): array
    {
        if (! $booking->starts_at) return [];
        if ($booking->mode?->value !== 'home' || ! $booking->schedule_ends_at) return [$booking->starts_at->toDateString()];

        $days = array_flip($booking->recurring_weekdays ?? []);
        $date = $booking->starts_at->copy()->startOfDay();
        $last = $booking->schedule_ends_at->copy()->startOfDay();
        $dates = [];
        while ($date->lte($last) && count($dates) < 35) {
            if (isset($days[$date->format('l')])) $dates[] = $date->toDateString();
            $date->addDay();
        }
        return $dates;
    }

    public static function startsAt(Booking $booking, string $date): Carbon
    {
        $day = Carbon::parse($date);
        return $booking->starts_at->copy()->setDate($day->year, $day->month, $day->day)->setSecond(0);
    }

    public static function validateOccurrence(Booking $booking, string $date): string
    {
        $date = Carbon::parse($date)->toDateString();
        if (! in_array($date, self::dates($booking), true)) {
            throw ValidationException::withMessages(['occurrence_date' => 'Choose a scheduled session date.']);
        }
        return $date;
    }

    public static function hasEvent(Booking $booking, string $type, string $date, ?int $actorId = null): bool
    {
        return $booking->sessionEvents()->where('event_type', $type)->whereDate('occurrence_date', $date)
            ->when($actorId, fn ($query) => $query->where('actor_id', $actorId))->exists();
    }

    public static function hasUnresolvedIssue(Booking $booking, string $date): bool
    {
        $lastReport = $booking->sessionEvents()->where('event_type', 'issue_reported')->whereDate('occurrence_date', $date)->latest('id')->value('id');
        if (! $lastReport) return false;
        $lastResolution = $booking->sessionEvents()->where('event_type', 'issue_resolved')->whereDate('occurrence_date', $date)->latest('id')->value('id');
        return ! $lastResolution || $lastResolution < $lastReport;
    }

    public static function settled(Booking $booking, string $date): bool
    {
        if (self::hasUnresolvedIssue($booking, $date)) return false;
        $bothConfirmed = $booking->student_id && $booking->tutor?->user_id
            && self::hasEvent($booking, 'completion_confirmed', $date, $booking->student_id)
            && self::hasEvent($booking, 'completion_confirmed', $date, $booking->tutor->user_id);
        return (bool) $bothConfirmed || self::hasEvent($booking, 'completion_auto_confirmed', $date);
    }

    public static function finalizeIfReady(Booking $booking, ?int $actorId, string $note = 'Both participants confirmed session completion.'): bool
    {
        if ($booking->status !== 'scheduled') return false;
        $dates = self::dates($booking);
        if (! $dates || ($booking->mode?->value === 'home' && $booking->schedule_ends_at?->isFuture())) return false;
        foreach ($dates as $date) if (! self::settled($booking, $date)) return false;

        $booking->update(['status' => 'completed']);
        $booking->statusLogs()->create(['from_status' => 'scheduled', 'to_status' => 'completed', 'actor_id' => $actorId, 'note' => $note]);
        if ($booking->enquiry) {
            $enquiry = $booking->enquiry;
            $from = $enquiry->status;
            $enquiry->update(['status' => 'completed']);
            $enquiry->statusLogs()->create(['from_status' => $from, 'to_status' => 'completed', 'actor_id' => $actorId, 'note' => $note]);
        }
        return true;
    }
}
