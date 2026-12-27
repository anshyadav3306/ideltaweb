<x-layouts.tutor title="Request details">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('tutor.requests.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">
            ← All requests
        </a>

        <section class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h2 class="text-xl font-bold text-ink">
                    {{ $enquiry->subject?->name ?? 'Request' }} · {{ $enquiry->classLevel?->name }}
                </h2>
                <x-status-pill :status="$enquiry->status" />
            </div>

            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                @if($enquiry->board)<div><dt class="text-muted">Board</dt><dd class="font-semibold text-ink">{{ $enquiry->board->name }}</dd></div>@endif
                @if($enquiry->stream)<div><dt class="text-muted">Stream</dt><dd class="font-semibold text-ink">{{ $enquiry->stream->name }}</dd></div>@endif
                <div>
                    <dt class="text-muted">Student</dt>
                    <dd class="font-semibold text-ink">{{ $enquiry->student?->name ?? 'Student' }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Mode</dt>
                    <dd class="font-semibold text-ink">
                        @if($enquiry->preferred_mode?->value === 'home')
                            Home
                        @elseif($enquiry->preferred_mode?->value === 'online')
                            Online
                        @else
                            Not specified
                        @endif
                    </dd>
                </div>
                @if($enquiry->locality)
                    <div>
                        <dt class="text-muted">Area</dt>
                        <dd class="font-semibold text-ink">{{ $enquiry->locality->name }}</dd>
                    </div>
                @endif
                @if($enquiry->preferred_weekdays)
                    <div>
                        <dt class="text-muted">Days available each week</dt>
                        <dd class="font-semibold text-ink">{{ implode(', ', $enquiry->preferred_weekdays) }}</dd>
                    </div>
                @elseif($enquiry->preferred_day)
                    <div>
                        <dt class="text-muted">Preferred day</dt>
                        <dd class="font-semibold text-ink">{{ $enquiry->preferred_day->format('j M Y') }}</dd>
                    </div>
                @endif
                @if($enquiry->preferred_time)
                    <div>
                        <dt class="text-muted">Preferred time</dt>
                        <dd class="font-semibold text-ink">
                            {{ \Illuminate\Support\Carbon::parse($enquiry->preferred_time)->format('g:i A') }}
                        </dd>
                    </div>
                @endif
                @if($enquiry->duration_minutes)
                    <div>
                        <dt class="text-muted">Duration</dt>
                        <dd class="font-semibold text-ink">{{ $enquiry->duration_minutes }} minutes</dd>
                    </div>
                @endif
                @if(in_array($enquiry->status, ['accepted', 'scheduled'], true) && $enquiry->student)
                    <div>
                        <dt class="text-muted">Student email</dt>
                        <dd class="break-all font-semibold text-ink"><a href="mailto:{{ $enquiry->student->email }}" class="text-brand-700 underline">{{ $enquiry->student->email }}</a></dd>
                    </div>
                    @if($enquiry->student->phone)
                        <div><dt class="text-muted">Student phone</dt><dd class="font-semibold text-ink"><a href="tel:{{ $enquiry->student->phone }}" class="text-brand-700 underline">{{ $enquiry->student->phone }}</a></dd></div>
                    @endif
                @endif
            </dl>

            @if($enquiry->message)
                <h3 class="mt-6 font-bold text-ink">Student message</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-muted">{{ $enquiry->message }}</p>
            @endif

            @if($enquiry->image_path)
                <a href="{{ route('requests.image', $enquiry) }}" class="mt-3 inline-block text-sm font-semibold text-brand-700 underline">
                    View attachment
                </a>
            @endif

            @if($errors->any())
                <div role="alert" class="mt-5 rounded-xl bg-brand-50 p-4 text-sm text-ink">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($canRespond)
                <form method="POST" action="{{ route('tutor.requests.accept', $enquiry) }}" class="mt-6 space-y-4 border-t border-line pt-5">
                    @csrf
                    <h3 class="font-bold text-ink">Accept and schedule</h3>
                    <div>
                        <label for="quoted_fee" class="block text-sm font-semibold text-ink">{{ $enquiry->preferred_mode?->value === 'home' ? 'Monthly home tuition fee (₹)' : 'Confirmed session fee (₹)' }}</label>
                        <input id="quoted_fee" name="quoted_fee" type="number" min="1" max="1000000" step="1" required value="{{ old('quoted_fee', $suggestedFee) }}"
                            class="mt-1 min-h-11 w-full rounded-xl border border-line p-3 focus:outline-brand-600">
                        <p class="mt-1 text-xs text-muted">{{ $suggestedFee !== null ? 'Suggested from your profile pricing. Confirm or adjust the amount before accepting.' : 'Enter the amount agreed with the student before accepting.' }}</p>
                    </div>
                    <div>
                        <label for="starts_at" class="block text-sm font-semibold text-ink">Session start (India time)</label>
                        @if($enquiry->preferred_mode?->value === 'home')<p class="mt-1 text-xs text-muted">Choose the first tuition date and time. This weekly schedule runs for one month; the student can request another month manually.</p>@endif
                        <input id="starts_at" name="starts_at" type="datetime-local" required value="{{ old('starts_at') }}"
                            class="mt-1 w-full rounded-xl border border-line p-3 focus:outline-brand-600">
                        @error('starts_at')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    @if($enquiry->preferred_mode?->value === 'home')
                        <fieldset class="rounded-xl border border-line p-3">
                            <legend class="px-1 text-sm font-semibold text-ink">Weekly tuition days</legend>
                            <p class="mb-2 text-xs text-muted">Choose from the days the student can attend.</p>
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                                @foreach($enquiry->preferred_weekdays ?? [] as $weekday)
                                    <label class="flex min-h-10 items-center gap-2 rounded-lg border border-line px-3 text-sm text-ink"><input type="checkbox" name="recurring_weekdays[]" value="{{ $weekday }}" @checked(in_array($weekday, old('recurring_weekdays', []), true)) class="size-4 rounded border-line text-brand-600">{{ $weekday }}</label>
                                @endforeach
                            </div>
                            @error('recurring_weekdays')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                        </fieldset>
                    @endif
                    @if($enquiry->preferred_mode?->value === 'online')
                        <div>
                            <label for="meeting_link" class="block text-sm font-semibold text-ink">Meeting link</label>
                            <input id="meeting_link" name="meeting_link" type="url" required value="{{ old('meeting_link') }}"
                                placeholder="https://" class="mt-1 w-full rounded-xl border border-line p-3 focus:outline-brand-600">
                            <p class="mt-1 text-xs leading-5 text-muted">Create a Google Meet or Zoom link, then paste it here. The student can join from My Sessions after you accept and any required payment is complete.</p>
                            @error('meeting_link')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                        </div>
                    @endif
                    <button class="min-h-11 rounded-xl bg-brand-600 px-5 font-semibold text-white hover:bg-brand-700">
                        Accept request
                    </button>
                </form>

                <form method="POST" action="{{ route('tutor.requests.decline', $enquiry) }}" class="mt-3">
                    @csrf
                    <button class="min-h-11 rounded-xl border border-brand-600 px-5 font-semibold text-brand-700 hover:bg-brand-50">
                        Decline request
                    </button>
                </form>
            @endif
        </section>
    </div>
</x-layouts.tutor>
