<ul class="divide-y divide-line">
    @forelse($sessions as $item)
        <li class="py-3">
            <p class="font-semibold text-ink">{{ $item->subject?->name ?? $item->enquiry?->subject?->name ?? 'Session' }}{{ $item->classLevel?->name ? ' · '.$item->classLevel->name : '' }}</p>
            <p class="mt-1 text-sm text-muted">
                {{ $item->student?->name ?? 'Student' }} · {{ $item->starts_at?->format('j M Y · g:i A') ?? 'Time not set' }}
            </p>
            @if($item->mode?->value === 'home' && $item->recurring_weekdays)
                <p class="mt-1 text-sm font-semibold text-brand-800">Weekly: {{ implode(', ', $item->recurring_weekdays) }} · ₹{{ number_format($item->quoted_fee) }} per month</p>
                <p class="text-xs text-muted">This schedule ends {{ $item->schedule_ends_at?->format('j M Y') }}. The student must request another month to renew.</p>
            @endif
            <x-status-pill :status="$item->status" class="mt-2" />
            @if($item->status === 'invited')<p class="mt-2 text-sm text-muted">Waiting for the student to accept. Payment is required before meeting access is enabled.</p>@endif
            @if($item->invitation_message)<p class="mt-2 rounded-xl bg-brand-50 p-3 text-sm text-muted">{{ $item->invitation_message }}</p>@endif
            @if($item->meeting_link && parse_url($item->meeting_link, PHP_URL_SCHEME) === 'https')
                <a href="{{ $item->meeting_link }}" target="_blank" rel="noopener noreferrer" class="ml-2 text-sm font-semibold text-brand-700 underline">Open session link</a>
            @endif
            @if($item->status === 'scheduled' && (($item->schedule_ends_at && $item->schedule_ends_at->isPast()) || (! $item->schedule_ends_at && $item->starts_at?->isPast())))
                <form method="POST" action="{{ route('tutor.sessions.complete', $item) }}" class="mt-3">
                    @csrf
                    <button class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Mark session complete</button>
                </form>
            @elseif($item->status === 'scheduled' && $item->starts_at?->isFuture())
                <details class="mt-3 rounded-xl border border-line p-3">
                    <summary class="cursor-pointer text-sm font-semibold text-brand-700">Change session time or link</summary>
                    <form method="POST" action="{{ route('tutor.sessions.reschedule', $item) }}" class="mt-3 space-y-3">
                        @csrf
                        <div><label for="starts-at-{{ $item->id }}" class="mb-1 block text-xs font-semibold text-muted">{{ $item->mode?->value === 'home' ? 'New first tuition date and time (India time)' : 'New session start (India time)' }}</label><input id="starts-at-{{ $item->id }}" type="datetime-local" name="starts_at" required value="{{ $item->starts_at->format('Y-m-d\TH:i') }}" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm">@if($item->mode?->value === 'home')<p class="mt-1 text-xs text-muted">Choose one of: {{ implode(', ', $item->recurring_weekdays ?? []) }}</p>@endif</div>
                        @if($item->mode?->value === 'online')<div><label for="meeting-link-{{ $item->id }}" class="mb-1 block text-xs font-semibold text-muted">HTTPS meeting link</label><input id="meeting-link-{{ $item->id }}" type="url" name="meeting_link" required value="{{ $item->meeting_link }}" placeholder="https://" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm"></div>@endif
                        <button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Save changes</button>
                    </form>
                </details>
                <form method="POST" action="{{ route('tutor.sessions.cancel', $item) }}" class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-end">
                    @csrf
                    <div class="min-w-0 flex-1"><label for="cancel-reason-{{ $item->id }}" class="mb-1 block text-xs font-semibold text-muted">Reason if you need to cancel</label><input id="cancel-reason-{{ $item->id }}" name="reason" required minlength="5" maxlength="500" class="min-h-10 w-full rounded-xl border border-line px-3 text-sm"></div>
                    <button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Cancel session</button>
                </form>
            @endif
        </li>
    @empty
        <li class="rounded-xl border border-dashed border-line bg-[#F6F2FF] p-4 text-sm text-muted">No sessions to show yet. Accepted requests will appear here.</li>
    @endforelse
</ul>
