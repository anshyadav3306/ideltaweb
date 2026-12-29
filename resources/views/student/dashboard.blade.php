<x-layouts.student title="Student dashboard">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-ink">Student dashboard</h2>
        <p class="mt-1 text-sm text-muted">Your student dashboard and request updates.</p>
    </div>

    @php($studentProfile = auth()->user()->studentProfile)
    @if(!auth()->user()->phone || !$studentProfile?->class_level_id || !$studentProfile?->board_id || !$studentProfile?->locality_id)
        <section role="status" class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-4">
            <div><h2 class="font-bold text-ink">Complete your profile</h2><p class="mt-1 text-sm text-muted">Add your phone, class, board and area so mentors can respond to your requests.</p></div>
            <a href="{{ route('student.profile') }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Complete profile</a>
        </section>
    @endif

    @if(session()->has('student.pending_enquiry'))
        <div class="mb-6 rounded-2xl border border-brand-200 bg-brand-50 p-4 text-sm text-brand-800">
            Your request is saved. <a class="font-bold underline" href="{{ route('request.create') }}">Review and send it</a>.
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <x-stat-card label="Upcoming Sessions" :value="$upcomingCount" description="Scheduled sessions that have not started yet." />
        <x-stat-card label="Completed Sessions" :value="$completedCount" description="Sessions marked complete." />
        <x-stat-card label="Saved Mentors" :value="$savedMentorsCount" description="Mentors in your bookmarks." />
    </div>

    <section class="mt-8">
        <h2 class="mb-4 text-lg font-bold text-ink">Next session</h2>
        @if($nextSession)
            @php($accepted = in_array($nextSession->enquiry?->status, ['accepted', 'scheduled'], true))
            @php($nextLink = $accepted ? $nextSession->studentMeetingLink() : null)
            <article class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-ink">{{ $nextSession->tutor?->user?->name ?? 'Mentor' }}</h3>
                        <p class="mt-1 text-sm text-muted">{{ $nextSession->starts_at->format('D, j M Y · g:i A') }}</p>
                        <p class="mt-2 text-sm text-muted">{{ str($nextSession->mode?->value ?? 'session')->replace('_', ' ')->title() }}@if($nextSession->duration_minutes) · {{ $nextSession->duration_minutes }} minutes @endif</p>
                    </div>
                    <x-status-pill status="scheduled" />
                </div>
                @if($nextLink)
                    <a href="{{ $nextLink }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Open session link</a>
                @elseif(!$accepted)
                    <p class="mt-4 text-sm text-muted">Session details will appear after the mentor accepts.</p>
                @elseif((float) $nextSession->quoted_fee > 0 && $nextSession->payment?->status !== 'paid')
                    <p class="mt-4 text-sm font-semibold text-brand-800">Next step: pay the session fee to unlock your meeting link.</p>
                    <form method="POST" action="{{ route('student.payments.start', $nextSession) }}" class="mt-3">@csrf<button class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Pay to unlock session</button></form>
                @endif
                @if($accepted && $nextSession->status === 'scheduled' && ((float) $nextSession->quoted_fee <= 0 || $nextSession->payment?->status === 'paid'))
                    <x-session-evidence :booking="$nextSession" participant="student" :compact="true" />
                @endif
            </article>
        @else
            <x-empty-state title="No upcoming sessions" description="When a mentor confirms a session, its details will appear here." action="Request help" :href="route('request.create', ['type' => 'doubt'])" />
        @endif
    </section>

    <section class="mt-8">
        <div class="mb-4 flex items-center justify-between gap-3"><h2 class="text-lg font-bold text-ink">Open requests</h2><a href="{{ route('student.sessions.index', ['tab' => 'requests']) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">View all</a></div>
        @if($openRequests->isEmpty())
            <x-empty-state title="No open requests" description="Your requests and mentor updates will appear here." action="Send a request" :href="route('request.create')" />
        @else
            <div class="space-y-3">
                @foreach($openRequests as $enquiry)
                    <a href="{{ route('student.requests.show', $enquiry) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-white p-4 hover:border-brand-200 focus-visible:outline-brand-600">
                        <span><span class="block font-semibold text-ink">{{ $enquiry->subject?->name ?? 'Request' }}</span><span class="mt-1 block text-sm text-muted">{{ $enquiry->tutor?->user?->name ?? 'Any available mentor' }}</span></span>
                        <x-status-pill :status="$enquiry->status" />
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-8">
        <h2 class="mb-4 text-lg font-bold text-ink">Quick actions</h2>
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('request.create', ['type' => 'doubt']) }}" class="rounded-2xl border border-line bg-white p-4 font-semibold text-ink hover:border-brand-200 hover:bg-brand-50">Solve a Doubt</a>
            <a href="{{ route('tutors') }}" class="rounded-2xl border border-line bg-white p-4 font-semibold text-ink hover:border-brand-200 hover:bg-brand-50">Find a Mentor Near You</a>
            <a href="{{ route('request.create', ['type' => 'home_tuition']) }}" class="rounded-2xl border border-line bg-white p-4 font-semibold text-ink hover:border-brand-200 hover:bg-brand-50">Book Home Tuition</a>
            <a href="{{ route('subjects') }}" class="rounded-2xl border border-line bg-white p-4 font-semibold text-ink hover:border-brand-200 hover:bg-brand-50">Explore Subjects</a>
        </div>
    </section>
</x-layouts.student>
