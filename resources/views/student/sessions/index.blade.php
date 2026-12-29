<x-layouts.student title="My Sessions">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div><h2 class="text-2xl font-extrabold text-ink">My Sessions</h2><p class="mt-1 text-sm text-muted">Requests and sessions connected to your account.</p></div>
        <a href="{{ route('request.create') }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">New request</a>
    </div>
    @error('payment')<p role="alert" class="mb-4 rounded-xl border border-brand-200 bg-brand-50 p-3 text-sm text-brand-800">{{ $message }}</p>@enderror
    @error('invitation')<p role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $message }}</p>@enderror
    <nav aria-label="Session views" class="mb-5 flex flex-wrap gap-2 border-b border-line pb-3">
        @foreach(['requests' => 'Requests', 'upcoming' => 'Upcoming', 'past' => 'Past'] as $key => $label)
            <a href="{{ route('student.sessions.index', ['tab' => $key]) }}" @class(['inline-flex min-h-11 items-center justify-center rounded-xl px-4 text-center text-sm font-semibold', $tab === $key ? 'bg-brand-600 text-white' : 'text-muted hover:bg-brand-50 hover:text-brand-700']) @if($tab === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    @if($tab === 'requests')
        @if($invitations->isNotEmpty())
            <section class="mb-5 space-y-3" aria-labelledby="session-invitations-heading">
                <h3 id="session-invitations-heading" class="text-lg font-bold text-ink">Session invitations</h3>
                @foreach($invitations as $invitation)
                    <article class="rounded-2xl border border-brand-200 bg-white p-4 sm:p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3"><div><h4 class="font-bold text-ink">{{ $invitation->subject?->name ?? 'Online session' }}{{ $invitation->classLevel?->name ? ' · '.$invitation->classLevel->name : '' }}</h4><p class="mt-1 text-sm text-muted">{{ $invitation->tutor?->user?->name ?? 'Mentor' }} · {{ $invitation->starts_at?->format('D, j M Y · g:i A') }} · {{ $invitation->duration_minutes }} min</p><p class="mt-2 font-semibold text-ink">Fee: ₹{{ number_format($invitation->quoted_fee) }}</p></div><x-status-pill status="invited" /></div>
                        @if($invitation->invitation_message)<p class="mt-3 rounded-xl bg-brand-50 p-3 text-sm text-muted">{{ $invitation->invitation_message }}</p>@endif
                        <p class="mt-3 text-sm text-muted">Accept to continue to payment. The meeting link appears after payment is confirmed.</p>
                        <div class="mt-4 flex flex-wrap gap-2"><form method="POST" action="{{ route('student.session-invitations.accept', $invitation) }}">@csrf<button class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Accept and continue to payment</button></form><form method="POST" action="{{ route('student.session-invitations.decline', $invitation) }}">@csrf<button class="inline-flex min-h-11 items-center rounded-xl border border-line px-4 text-sm font-semibold text-muted hover:bg-brand-50">Decline</button></form></div>
                    </article>
                @endforeach
            </section>
        @endif
        <form method="GET" class="mb-5 grid gap-3 rounded-2xl border border-line bg-white p-4 sm:grid-cols-[1fr_10rem_10rem_auto] sm:items-end">
            <input type="hidden" name="tab" value="requests">
            <div><label for="request-search" class="mb-1 block text-sm font-semibold text-ink">Search mentor or subject</label><input id="request-search" name="q" value="{{ request('q') }}" type="search" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"></div>
            <div><label for="request-status" class="mb-1 block text-sm font-semibold text-ink">Status</label><select id="request-status" name="status" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">All statuses</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>@endforeach</select></div>
            <div><label for="request-type" class="mb-1 block text-sm font-semibold text-ink">Type</label><select id="request-type" name="type" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">All types</option>@foreach($types as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ str($type)->replace('_', ' ')->title() }}</option>@endforeach</select></div>
            <button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Filter</button>
        </form>
        @if($requests->isEmpty() && $invitations->isEmpty())
            <x-empty-state title="No requests yet" description="Send a request and its status will appear here." action="Send a request" :href="route('request.create')" />
        @elseif($requests->isNotEmpty())
            <div class="space-y-3">
                @foreach($requests as $enquiry)
                    <a href="{{ route('student.requests.show', $enquiry) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-white p-4 hover:border-brand-200">
                        <div><h3 class="font-bold text-ink">{{ $enquiry->subject?->name ?? 'Request' }} · {{ str($enquiry->type)->replace('_', ' ')->title() }}</h3><p class="mt-1 text-sm text-muted">{{ $enquiry->tutor?->user?->name ?? 'Any available mentor' }} · {{ $enquiry->created_at->format('j M Y') }}</p></div>
                        <x-status-pill :status="$enquiry->status" />
                    </a>
                @endforeach
            </div>
            <div class="mt-5">{{ $requests->links() }}</div>
        @endif
    @elseif($tab === 'upcoming')
        @if($upcoming->isEmpty())
            <x-empty-state title="No upcoming sessions" description="Accepted session details will appear here." action="Request help" :href="route('request.create', ['type' => 'doubt'])" />
        @else
            <div class="space-y-3">@foreach($upcoming as $booking)
                @php($accepted = in_array($booking->status, ['scheduled', 'awaiting_payment'], true) && (! $booking->enquiry || in_array($booking->enquiry->status, ['accepted', 'scheduled'], true)))
                @php($paymentRequired = in_array($booking->mode?->value, ['home', 'online'], true) && $booking->quoted_fee > 0)
                @php($paid = $booking->payment?->status === 'paid')
                @php($link = $accepted ? $booking->studentMeetingLink() : null)
                <article class="rounded-2xl border border-line bg-white p-4 sm:p-5">
                    <div class="flex flex-wrap justify-between gap-3"><div><h3 class="font-bold text-ink">{{ $booking->tutor?->user?->name ?? 'Mentor' }}</h3><p class="mt-1 text-sm text-muted">{{ $booking->subject?->name ?? $booking->enquiry?->subject?->name ?? 'Session' }}{{ $booking->classLevel?->name ? ' · '.$booking->classLevel->name : '' }}</p><p class="mt-1 text-sm text-muted">{{ $booking->starts_at?->format('D, j M Y · g:i A') ?? 'Schedule to be confirmed' }} · {{ $booking->mode?->value === 'home' ? 'Home' : 'Online' }}</p></div><x-status-pill :status="$booking->status" /></div>
                    @if($booking->mode?->value === 'home' && $booking->recurring_weekdays)<p class="mt-2 text-sm font-semibold text-brand-800">Weekly: {{ implode(', ', $booking->recurring_weekdays) }}</p><p class="text-xs text-muted">Monthly fee covers this schedule through {{ $booking->schedule_ends_at?->format('j M Y') }}. Request another month to renew.</p>@endif
                    @if($paymentRequired)
                        <p class="mt-3 text-sm font-semibold text-ink">{{ $booking->mode?->value === 'home' ? 'Monthly home tuition fee' : 'Session fee' }}: ₹{{ number_format($booking->quoted_fee) }}</p>
                        @if($paid)
                            <p class="mt-1 text-sm font-semibold text-green-700">Step 1 complete: payment confirmed.</p>
                            @if($booking->mode?->value === 'online')<p class="mt-1 text-sm text-muted">Next: open the session link, then check in when you join.</p>@else<p class="mt-1 text-sm text-muted">Next: attend your lesson, then check in here.</p>@endif
                        @else
                            <form method="POST" action="{{ route('student.payments.start', $booking) }}" class="mt-3">
                                @csrf
                                <button class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Step 1: Pay to unlock session</button>
                            </form>
                            <p class="mt-2 text-xs text-muted">Secure checkout is handled by Razorpay. The session payment will be recorded on your booking.</p>
                        @endif
                    @endif
                    @if($link)
                        <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Open session link</a>
                    @elseif($booking->status === 'awaiting_payment')
                        <p class="mt-3 text-sm text-muted">Next step: pay the fee to confirm the session and unlock the meeting link.</p>
                    @elseif(!$accepted)
                        <p class="mt-3 text-sm text-muted">The mentor’s confirmation is pending.</p>
                    @endif
                    @if($booking->status === 'scheduled' && (! $paymentRequired || $paid))
                        <x-session-evidence :booking="$booking" participant="student" />
                    @endif
                </article>
            @endforeach</div>
            <div class="mt-5">{{ $upcoming->links() }}</div>
        @endif
    @else
        @if($past->isEmpty())
            <x-empty-state title="No past sessions" description="Completed or cancelled sessions will appear here." />
        @else
            <div class="space-y-3">@foreach($past as $booking)
                <article class="rounded-2xl border border-line bg-white p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                    <div><h3 class="font-bold text-ink">{{ $booking->tutor?->user?->name ?? 'Mentor' }}</h3><p class="mt-1 text-sm text-muted">{{ $booking->starts_at?->format('D, j M Y · g:i A') ?? $booking->updated_at?->format('j M Y') }} · {{ $booking->mode?->value === 'home' ? 'Home' : 'Online' }}</p>@if($booking->mode?->value === 'home' && $booking->recurring_weekdays)<p class="mt-1 text-sm text-muted">Weekly: {{ implode(', ', $booking->recurring_weekdays) }}</p>@endif</div>
                    <div class="flex items-center gap-3">
                        <x-status-pill :status="$booking->status" />
                        @if($booking->status === 'completed' && ! $booking->review)
                            <a href="{{ route('student.reviews.create', $booking) }}" class="min-h-11 rounded-xl border border-brand-600 px-3 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">Leave a review</a>
                        @endif
                        @if($booking->mode?->value === 'home' && $booking->status === 'completed')
                            <a href="{{ route('request.create', ['type' => 'home_tuition', 'tutor' => $booking->tutor?->slug]) }}" class="min-h-11 rounded-xl border border-brand-600 px-3 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">Request another month</a>
                        @endif
                    </div>
                    @if($booking->status === 'scheduled' && (! $booking->payment || $booking->payment->status === 'paid'))<x-session-evidence :booking="$booking" participant="student" />@endif
                </article>
            @endforeach</div>
            <div class="mt-5">{{ $past->links() }}</div>
        @endif
    @endif
</x-layouts.student>
