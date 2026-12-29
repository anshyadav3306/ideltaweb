@props(['booking', 'participant' => 'student', 'compact' => false])
@php
    $viewerId = auth()->id();
    $events = $booking->sessionEvents ?? collect();
    $mentorId = $booking->tutor?->user_id;
    $dates = \App\Support\SessionEvidence::dates($booking);
    if ($compact) {
        $dates = array_values(array_filter($dates, function ($date) use ($booking): bool {
            $start = \App\Support\SessionEvidence::startsAt($booking, $date);
            $checkInCloses = $start->copy()->addMinutes($booking->mode?->value === 'home' ? 240 : max(90, (int) ($booking->duration_minutes ?? 60) + 30));

            return $checkInCloses->gte(now());
        }));
        $dates = array_slice($dates, 0, 1);
    }
@endphp
<section class="mt-4 rounded-xl border border-line bg-[#FBFAFF] p-3 sm:p-4" aria-label="Session attendance and confirmations">
    <h4 class="font-bold text-ink">Session check-in</h4>
    <p class="mt-1 text-xs text-muted">Open the session link, check in when you join, then confirm completion after the lesson. iDelta timestamps each action.</p>
    <div class="mt-3 space-y-3">
        @foreach($dates as $date)
            @php
                $start = \App\Support\SessionEvidence::startsAt($booking, $date);
                $mineChecked = $events->contains(fn ($event) => $event->event_type === 'check_in' && $event->occurrence_date?->toDateString() === $date && (int) $event->actor_id === (int) $viewerId);
                $otherId = (int) $viewerId === (int) $booking->student_id ? $mentorId : $booking->student_id;
                $otherChecked = $events->contains(fn ($event) => $event->event_type === 'check_in' && $event->occurrence_date?->toDateString() === $date && (int) $event->actor_id === (int) $otherId);
                $mineConfirmed = $events->contains(fn ($event) => $event->event_type === 'completion_confirmed' && $event->occurrence_date?->toDateString() === $date && (int) $event->actor_id === (int) $viewerId);
                $otherConfirmed = $events->contains(fn ($event) => $event->event_type === 'completion_confirmed' && $event->occurrence_date?->toDateString() === $date && (int) $event->actor_id === (int) $otherId);
                $bothConfirmed = $mineConfirmed && $otherConfirmed;
                $autoConfirmed = $events->contains(fn ($event) => $event->event_type === 'completion_auto_confirmed' && $event->occurrence_date?->toDateString() === $date);
                $openIssue = \App\Support\SessionEvidence::hasUnresolvedIssue($booking, $date);
                $checkInOpen = now()->between($start->copy()->subMinutes(30), $start->copy()->addMinutes($booking->mode?->value === 'home' ? 240 : max(90, (int) ($booking->duration_minutes ?? 60) + 30)));
                $completionOpen = $start->copy()->addMinutes((int) ($booking->duration_minutes ?: 60))->isPast();
            @endphp
            <article class="rounded-lg border border-line bg-white p-3">
                <div class="flex flex-wrap items-center justify-between gap-2"><p class="font-semibold text-ink">{{ $start->format('D, j M Y · g:i A') }}</p>@if($openIssue)<span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-900">Admin review open</span>@elseif($autoConfirmed)<span class="rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Confirmed after 24 hours</span>@endif</div>
                <p class="mt-1 text-xs text-muted">You: {{ $mineChecked ? 'Checked in' : 'Not checked in' }} · Other participant: {{ $otherChecked ? 'Checked in' : 'Not checked in' }}</p>
                <p class="mt-1 text-xs text-muted">Completion: {{ $mineConfirmed ? 'you confirmed' : 'your confirmation pending' }} · {{ $otherConfirmed ? 'other participant confirmed' : 'other confirmation pending' }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if(! $mineChecked && $checkInOpen && $booking->status === 'scheduled')
                        <form method="POST" action="{{ route($participant.'.sessions.check-in', $booking) }}">@csrf<input type="hidden" name="occurrence_date" value="{{ $date }}"><button class="min-h-10 rounded-lg bg-brand-600 px-3 text-sm font-semibold text-white">Check in now</button></form>
                    @elseif(! $mineChecked && $start->isFuture() && $booking->status === 'scheduled')
                        <p class="text-xs text-muted">Next step: come back 30 minutes before this session to check in.</p>
                    @elseif(! $mineChecked && $start->isPast() && $booking->status === 'scheduled')
                        <p class="text-xs text-muted">The check-in window has passed. Use “Report an issue” below if you could not join.</p>
                    @elseif($mineChecked && ! $completionOpen && ! $mineConfirmed)
                        <p class="text-xs text-muted">Next step: confirm the lesson here after it ends.</p>
                    @endif
                    @if($mineChecked && ! $mineConfirmed && $completionOpen && ! $openIssue && $booking->status === 'scheduled')
                        <form method="POST" action="{{ route($participant.'.sessions.confirm-completion', $booking) }}">@csrf<input type="hidden" name="occurrence_date" value="{{ $date }}"><button class="min-h-10 rounded-lg border border-brand-600 px-3 text-sm font-semibold text-brand-700">Confirm lesson completed</button></form>
                    @endif
                    @if(! $openIssue && ! $autoConfirmed && $start->isPast() && $booking->status === 'scheduled')
                        <details><summary class="flex min-h-10 cursor-pointer items-center rounded-lg border border-line px-3 text-sm font-semibold text-muted">Report an issue</summary><form method="POST" action="{{ route($participant.'.sessions.report-issue', $booking) }}" class="mt-2 flex flex-col gap-2 sm:flex-row">@csrf<input type="hidden" name="occurrence_date" value="{{ $date }}"><label class="sr-only" for="session-issue-{{ $booking->id }}-{{ $date }}">Explain the issue</label><input id="session-issue-{{ $booking->id }}-{{ $date }}" name="note" required minlength="5" maxlength="1000" placeholder="What happened?" class="min-h-10 min-w-0 flex-1 rounded-lg border border-line px-3 text-sm"><button class="min-h-10 rounded-lg border border-red-300 px-3 text-sm font-semibold text-red-700">Send to iDelta</button></form></details>
                    @endif
                </div>
                @if($mineConfirmed || $otherConfirmed)
                    <p class="mt-2 rounded-lg bg-blue-50 p-2 text-xs text-blue-900">{{ $bothConfirmed ? 'Both participants confirmed; session settled.' : ($autoConfirmed ? 'Confirmed after the 24-hour issue window.' : 'A 24-hour issue window is open after the first confirmation.') }}</p>
                @endif
                @foreach($events->filter(fn ($event) => $event->occurrence_date?->toDateString() === $date && in_array($event->event_type, ['issue_reported', 'issue_resolved'], true)) as $issueEvent)
                    <p class="mt-2 rounded-lg bg-amber-50 p-2 text-xs text-amber-900">{{ $issueEvent->event_type === 'issue_reported' ? 'Issue reported' : 'Admin decision' }} · {{ $issueEvent->created_at?->format('j M Y · g:i A') }}@if($issueEvent->note) — {{ $issueEvent->note }}@endif</p>
                @endforeach
            </article>
        @endforeach
    </div>
</section>
