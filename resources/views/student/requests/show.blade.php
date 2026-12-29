<x-layouts.student title="Request details">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('student.sessions.index', ['tab' => 'requests']) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">← My Sessions</a>
        <div class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ str($enquiry->type)->replace('_', ' ')->title() }}</p><h2 class="mt-1 text-2xl font-extrabold text-ink">{{ $enquiry->subject?->name ?? 'Request' }} · {{ $enquiry->classLevel?->name }}</h2><p class="mt-2 text-sm text-muted">Sent {{ $enquiry->created_at->format('j M Y · g:i A') }}</p></div>
                <x-status-pill :status="$enquiry->status" />
            </div>

            <dl class="mt-6 grid gap-4 border-t border-line pt-5 sm:grid-cols-2">
                @if($enquiry->board)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Board</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->board->name }}</dd></div>@endif
                @if($enquiry->stream)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Stream</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->stream->name }}</dd></div>@endif
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Mentor</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->tutor?->user?->name ?? 'Any available mentor' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Request mode</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->preferred_mode?->value === 'home' ? 'Home' : 'Online' }}</dd></div>
                @if($enquiry->duration_minutes)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Session length</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->duration_minutes }} minutes</dd></div>@endif
                @if($enquiry->booking?->quoted_fee !== null)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">{{ $enquiry->preferred_mode?->value === 'home' ? 'Monthly home tuition fee' : 'Confirmed session fee' }}</dt><dd class="mt-1 font-semibold text-ink">₹{{ number_format($enquiry->booking->quoted_fee) }}</dd></div>@endif
                @if($enquiry->preferred_weekdays)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Days available each week</dt><dd class="mt-1 font-semibold text-ink">{{ implode(', ', $enquiry->preferred_weekdays) }}</dd></div>@elseif($enquiry->preferred_day)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Preferred day</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->preferred_day->format('D, j M Y') }}</dd></div>@endif
                @if($enquiry->preferred_time)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Preferred time</dt><dd class="mt-1 font-semibold text-ink">{{ \Illuminate\Support\Carbon::parse($enquiry->preferred_time)->format('g:i A') }}</dd></div>@endif
                @if($enquiry->locality)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">Area</dt><dd class="mt-1 font-semibold text-ink">{{ $enquiry->locality->name }}</dd></div>@endif
            </dl>

            <section class="mt-6 border-t border-line pt-5"><h3 class="font-bold text-ink">Your message</h3><p class="mt-2 whitespace-pre-line text-sm leading-6 text-muted">{{ $enquiry->message }}</p>
                @if($enquiry->image_path)<a href="{{ route('requests.image', $enquiry) }}" class="mt-3 inline-flex min-h-11 items-center rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">View attached image</a>@endif
            </section>

            @if($contactVisible)
                <section class="mt-6 rounded-2xl border border-brand-200 bg-brand-50 p-4"><h3 class="font-bold text-ink">Mentor contact</h3><p class="mt-1 text-sm text-muted">The mentor accepted your request.</p>
                    @if($mentorContact['email'])<p class="mt-3 text-sm text-ink">Email: <a class="font-semibold text-brand-600 underline" href="mailto:{{ $mentorContact['email'] }}">{{ $mentorContact['email'] }}</a></p>@endif
                    @if($mentorContact['phone'])<p class="mt-1 text-sm text-ink">Phone: <a class="font-semibold text-brand-600 underline" href="tel:{{ $mentorContact['phone'] }}">{{ $mentorContact['phone'] }}</a></p>@endif
                    @if($meetingLink)<a href="{{ $meetingLink }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Open session link</a>@endif
                    @if($enquiry->booking && (float) $enquiry->booking->quoted_fee > 0 && $enquiry->booking->payment?->status !== 'paid')
                        <p class="mt-3 text-sm text-muted">Next step: pay the session fee to unlock your meeting link.</p>
                        <form method="POST" action="{{ route('student.payments.start', $enquiry->booking) }}" class="mt-3">@csrf<button class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Pay to unlock session</button></form>
                    @endif
                </section>
            @else
                <p class="mt-5 rounded-xl bg-brand-50 p-3 text-sm text-muted">Mentor phone, email, and any session link are shown here after the mentor accepts.</p>
            @endif

            @if($canCancel)
                <form method="POST" action="{{ route('student.requests.cancel', $enquiry) }}" class="mt-6" x-data="{confirming:false}">@csrf
                    <button type="button" x-show="!confirming" @click="confirming=true" class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Cancel request</button>
                    <div x-cloak x-show="confirming" class="flex flex-wrap items-center gap-3"><p class="text-sm text-muted">Cancel this request?</p><button class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Confirm cancellation</button><button type="button" @click="confirming=false" class="min-h-11 rounded-xl px-3 text-sm font-semibold text-brand-700">Keep request</button></div>
                </form>
            @endif
        </div>

        <section class="mt-7"><h3 class="mb-4 text-lg font-bold text-ink">Request timeline</h3>
            @if($enquiry->statusLogs->isEmpty())<x-empty-state title="No status updates yet" description="Status updates will appear here." />
            @else
                <ol class="space-y-3 border-l-2 border-brand-100 pl-4">
                    @foreach($enquiry->statusLogs as $log)
                        <li class="relative rounded-xl border border-line bg-white p-4"><span class="absolute -left-[1.42rem] top-5 h-3 w-3 rounded-full border-2 border-white bg-brand-600"></span><div class="flex flex-wrap items-center justify-between gap-2"><x-status-pill :status="$log->to_status" /><time class="text-xs text-muted" datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->format('j M Y · g:i A') }}</time></div>@if($log->note)<p class="mt-2 text-sm text-muted">{{ $log->note }}</p>@endif</li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>
</x-layouts.student>
