<x-dynamic-component :component="auth()->user()?->role?->value === 'student' ? 'layouts.student' : 'layouts.auth'" title="Send a Request">
    <div class="mx-auto max-w-3xl">
        <a href="{{ auth()->check() ? route('student.dashboard') : route('home') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">← Back</a>
        <h2 class="mt-3 text-2xl font-extrabold text-ink">
            {{ $type === 'home_tuition' ? 'Request Home Tuition' : ($type === 'doubt' ? 'Solve a Doubt' : ($type === 'demo' ? 'Book a Session' : 'Request this Mentor')) }}
        </h2>
        <p class="mt-2 text-sm leading-6 text-muted">Share what you need. A mentor can review your request and respond with next steps. Mentor contact details appear only after acceptance.</p>

        @if($errors->any())
            <div role="alert" class="mt-5 rounded-xl border border-brand-200 bg-brand-50 p-4 text-sm font-medium text-brand-800">Please check the highlighted fields and try again.</div>
        @endif
        @if(!auth()->check())
            <p class="mt-4 rounded-xl bg-brand-50 p-3 text-sm text-brand-800">Your details will be kept while you create an account or log in.</p>
        @endif
        @if(auth()->user()?->studentProfile?->date_of_birth && auth()->user()->studentProfile->date_of_birth->gt(now()->subYears(18)) && !auth()->user()->studentProfile->consent_at)
            <p class="mt-4 rounded-xl bg-brand-50 p-3 text-sm text-brand-800">Parent or guardian details and consent are needed before sending your first request. <a href="{{ route('student.profile', ['tab' => 'parents']) }}" class="font-bold underline">Add them in your profile</a>.</p>
        @endif

        <form method="POST" action="{{ route('request.store') }}" enctype="multipart/form-data"
              x-data="{ ...subjectCatalogue(@js($subjectOptions), @js($classes->where('group', 'school')->pluck('id')->values())),
                  mentorId: @js($tutor?->id ?? old('tutor_profile_id', $draft['tutor_profile_id'] ?? '')),
                  subjectList: @js($subjects->map(fn ($subject) => ['id' => $subject->id, 'name' => $subject->name])->values()),
                  classId: @js(old('class_level_id', $draft['class_level_id'] ?? $profile?->class_level_id ?? '')),
                  boardId: @js(old('board_id', $draft['board_id'] ?? $profile?->board_id ?? '')),
                  streamId: @js(old('stream_id', $draft['stream_id'] ?? $profile?->stream_id ?? '')),
                  subjectId: @js(old('subject_id', $draft['subject_id'] ?? '')),
                  mentorOptions: @js($mentorOptions), rates: @js($mentorRates),
                  duration: @js($draft['duration_minutes'] ?? ''), submitting: false,
                  assignments() { return this.mentorId ? (this.mentorOptions[this.mentorId] || []) : [] },
                  classAllowed(id) { return !this.mentorId || this.mentorClassAllowed(id, this.assignments()) },
                  boardForMentorAllowed(id) { return !this.mentorId || this.mentorBoardAllowed(this.classId, id, this.assignments()) },
                  streamForMentorAllowed(id) { return !this.mentorId || this.mentorStreamAllowed(this.classId, this.boardId, id, this.assignments()) },
                  allowed(id) { return this.subjectAllowed(id, this.classId, this.boardId, this.streamId, this.mentorId ? this.assignments() : undefined) }
              }" @submit="submitting = true" class="mt-6 space-y-5 rounded-3xl border border-line bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
            @if($tutor)
                <input type="hidden" name="tutor_profile_id" value="{{ $tutor->id }}">
                <div class="rounded-2xl bg-brand-50 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-muted">Selected mentor</p><p class="mt-1 font-bold text-ink">{{ $tutor->user->name }}</p></div>
            @else
                <div>
                    <label for="tutor_profile_id" class="mb-1.5 block text-sm font-semibold text-ink">Mentor</label>
                    <select id="tutor_profile_id" name="tutor_profile_id" x-model="mentorId" @change="classId = ''; boardId = ''; streamId = ''; subjectId = ''; duration = ''" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100">
                        <option value="">Any available mentor</option>
                        @foreach($mentors as $mentor)<option value="{{ $mentor->id }}">{{ $mentor->user->name }}</option>@endforeach
                    </select>
                    @error('tutor_profile_id')<p class="mt-1 text-sm font-medium text-brand-800" role="alert">{{ $message }}</p>@enderror
                </div>
            @endif

            @if($subjects->isEmpty() || $classes->isEmpty())
                <x-empty-state title="Request options are not ready" description="Subject and class options will appear here when the platform lookups are available." />
            @else
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label for="class_level_id" class="mb-1.5 block text-sm font-semibold text-ink">Class or level</label><select id="class_level_id" name="class_level_id" x-model="classId" @change="boardId = ''; streamId = ''; subjectId = ''" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose a class or level</option>@foreach($classes as $class)<option value="{{ $class->id }}" :disabled="!classAllowed({{ $class->id }})">{{ $class->name }}</option>@endforeach</select>@error('class_level_id')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>
                    <div x-show="school(classId)" x-cloak><label for="board_id" class="mb-1.5 block text-sm font-semibold text-ink">Board</label><select id="board_id" name="board_id" x-model="boardId" :disabled="!school(classId)" :required="school(classId)" @change="streamId = ''; subjectId = ''" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose a board</option>@foreach($boards as $board)<option value="{{ $board->id }}" :disabled="!boardAllowed(classId, {{ $board->id }}) || !boardForMentorAllowed({{ $board->id }})">{{ $board->name }}</option>@endforeach</select>@error('board_id')<p role="alert" class="mt-1 text-sm text-brand-800">{{ $message }}</p>@enderror</div>
                    <div x-show="hasStreams(classId, boardId)" x-cloak><label for="stream_id" class="mb-1.5 block text-sm font-semibold text-ink">Stream</label><select id="stream_id" name="stream_id" x-model="streamId" :disabled="!hasStreams(classId, boardId)" :required="hasStreams(classId, boardId)" @change="subjectId = ''" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose a stream</option>@foreach($streams as $stream)<option value="{{ $stream->id }}" :disabled="!streamAllowed(classId, boardId, {{ $stream->id }}) || !streamForMentorAllowed({{ $stream->id }})">{{ $stream->name }}</option>@endforeach</select>@error('stream_id')<p role="alert" class="mt-1 text-sm text-brand-800">{{ $message }}</p>@enderror</div>
                    <div><label for="subject_id" class="mb-1.5 block text-sm font-semibold text-ink">Subject</label><select id="subject_id" name="subject_id" x-model="subjectId" :disabled="!classId || (school(classId) && !boardId) || (hasStreams(classId, boardId) && !streamId)" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose a subject</option><template x-for="subject in subjectList.filter(item => allowed(item.id))" :key="subject.id"><option :value="subject.id" x-text="subject.name"></option></template></select>@error('subject_id')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>
                </div>

                @if($type === 'home_tuition')
                    <div><label for="locality_id" class="mb-1.5 block text-sm font-semibold text-ink">Your area in Navi Mumbai</label><select id="locality_id" name="locality_id" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose an area</option>@foreach($localities as $locality)<option value="{{ $locality->id }}" @selected((string) old('locality_id', $draft['locality_id'] ?? '') === (string) $locality->id)>{{ $locality->name }}</option>@endforeach</select>@error('locality_id')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>
                    <p class="rounded-xl bg-brand-50 p-3 text-sm text-muted">Request type: Home tuition. Fees are listed by the mentor or shared before you confirm.</p>
                @elseif($type === 'demo')
                    @if($startNow)
                        <p class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-900">You’re asking to start as soon as possible. The mentor must accept and share the meeting link before the session can begin.</p>
                    @else
                        <p class="rounded-xl bg-brand-50 p-3 text-sm text-muted">Request an online session. Your mentor will confirm the time and share the meeting link if they accept.</p>
                    @endif
                @elseif($type === 'doubt')
                    <p class="rounded-xl bg-brand-50 p-3 text-sm text-muted">Request type: Doubt help. A mentor will review your question and follow up with next steps.</p>
                @endif

                @if($tutor)
                    <div>
                        <label for="duration_minutes" class="mb-1.5 block text-sm font-semibold text-ink">Session length</label>
                        @if($tutor->rates->isNotEmpty())
                            @if($tutor->fee_per_minute !== null)
                                <p class="mb-2 text-sm text-muted">Online rate ₹{{ rtrim(rtrim(number_format((float) $tutor->fee_per_minute, 2, '.', ''), '0'), '.') }} / min</p>
                            @endif
                            <select id="duration_minutes" name="duration_minutes" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose a listed session length</option>@foreach($tutor->rates as $rate)<option value="{{ $rate->duration_minutes }}" @selected((string) old('duration_minutes', $draft['duration_minutes'] ?? '') === (string) $rate->duration_minutes)>{{ $rate->duration_minutes }} minutes · ₹{{ number_format($rate->fee_inr) }}</option>@endforeach</select>
                        @else
                            <p class="rounded-xl bg-brand-50 p-3 text-sm text-muted">No session length is listed yet. The fee and session details will be set by the mentor before you confirm.</p>
                        @endif
                        @error('duration_minutes')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror
                    </div>
                @else
                    <div>
                        <label for="duration_minutes" class="mb-1.5 block text-sm font-semibold text-ink">Session length</label>
                        <select id="duration_minutes" name="duration_minutes" x-model="duration" :disabled="!mentorId || !(rates[mentorId] || []).length" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm disabled:bg-brand-50 disabled:text-muted">
                            <option value="">Choose a mentor to see listed lengths</option>
                            <template x-for="rate in (rates[mentorId] || [])" :key="rate.duration"><option :value="rate.duration" x-text="`${rate.duration} minutes · ₹${rate.fee}`"></option></template>
                        </select>
                        <p class="mt-1 text-xs text-muted">If no length is listed, the mentor will share the fee and session details before you confirm.</p>
                        @error('duration_minutes')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror
                    </div>
                @endif

                @php($selectedWeekdays = old('preferred_weekdays', $draft['preferred_weekdays'] ?? ($startNow ? [now('Asia/Kolkata')->format('l')] : [])))
                <div class="grid gap-4 sm:grid-cols-2">
                    <fieldset><legend class="mb-1.5 block text-sm font-semibold text-ink">Days you can attend each week</legend><div class="grid grid-cols-2 gap-2 sm:grid-cols-2">@foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $weekday)<label class="flex min-h-11 items-center gap-2 rounded-xl border border-line px-3 text-sm text-ink"><input type="checkbox" name="preferred_weekdays[]" value="{{ $weekday }}" @checked(in_array($weekday, $selectedWeekdays ?? [], true)) class="size-4 rounded border-line text-brand-600 focus:ring-brand-600">{{ $weekday }}</label>@endforeach</div>@error('preferred_weekdays')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</fieldset>
                    <div><label for="preferred_time" class="mb-1.5 block text-sm font-semibold text-ink">Preferred time</label><input id="preferred_time" name="preferred_time" type="time" value="{{ old('preferred_time', $draft['preferred_time'] ?? ($startNow ? now('Asia/Kolkata')->format('H:i') : '')) }}" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm">@error('preferred_time')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>
                </div>

                <div><label for="message" class="mb-1.5 block text-sm font-semibold text-ink">{{ $type === 'doubt' ? 'Your doubt or topic' : 'What help do you need?' }}</label><textarea id="message" name="message" rows="5" required maxlength="5000" class="w-full rounded-xl border border-line bg-white px-3 py-2.5 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100" placeholder="Describe what you need help with.">{{ old('message', $draft['message'] ?? ($startNow ? 'I would like to start a session as soon as possible if you are available.' : '')) }}</textarea>@error('message')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>

                @if($type === 'doubt')
                    <div><label for="image" class="mb-1.5 block text-sm font-semibold text-ink">Optional image of your doubt</label><input id="image" name="image" type="file" accept="image/jpeg,image/png" class="block min-h-11 w-full rounded-xl border border-line bg-white p-2 text-sm"><p class="mt-1 text-xs text-muted">JPG or PNG, up to 4 MB. @if(!empty($draft['image_path'])) An image from your saved request is already attached. @endif</p>@error('image')<p role="alert" class="mt-1 text-sm font-medium text-brand-800">{{ $message }}</p>@enderror</div>
                @endif

                <div class="rounded-xl border border-line p-4 text-sm text-muted">Your request expires if it is not accepted within {{ config('idelta.requests.expiry_hours', 24) }} hours. You can cancel while it is new or awaiting a mentor.</div>
                <button :disabled="submitting" class="min-h-12 w-full rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700 disabled:cursor-wait disabled:opacity-70"><span x-show="!submitting">Send request</span><span x-cloak x-show="submitting">Sending…</span></button>
            @endif
        </form>
    </div>
</x-dynamic-component>
