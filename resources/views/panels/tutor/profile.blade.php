<x-layouts.tutor title="Mentor profile">
    <section class="mb-5 rounded-2xl border border-line bg-white p-5 sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-ink">Your mentor profile</h2>
                <p class="mt-1 text-sm text-muted">Add the details students need to find the right support.</p>
            </div>
            <x-status-pill :status="$profile->verification_status" />
        </div>
        @if($profile->rejection_reason)
            <p class="mt-4 rounded-xl border border-[#E6E1F2] bg-[#F6F2FF] p-3 text-sm text-[#3B1287]">{{ $profile->rejection_reason }}</p>
        @endif
        @if($profile->verification_status === 'pending')
            <p class="mt-4 rounded-xl bg-[#F6F2FF] p-3 text-sm text-[#3B1287]">Your profile is being reviewed. Profile details are locked until the review is complete; you may replace a document if the review team asks.</p>
        @endif
    </section>

    @if($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-semibold">Please check these details:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tutor.account.photo.update') }}" enctype="multipart/form-data" class="mb-5 rounded-2xl border border-line bg-white p-5 sm:p-7">
        @csrf @method('PATCH')
        <div class="flex flex-wrap items-center gap-4">
            <x-avatar :name="auth()->user()->name" :photo="auth()->user()->avatar_path" :user-id="auth()->user()->id" size="h-16 w-16" />
            <div class="min-w-0 flex-1">
                <label for="mentor-profile-photo" class="mb-1.5 block text-sm font-semibold text-ink">Profile photo</label>
                <input id="mentor-profile-photo" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="block min-h-11 w-full rounded-xl border border-line bg-white p-2 text-sm text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand-100 file:px-3 file:py-2 file:font-semibold file:text-brand-800">
                <p class="mt-1 text-xs text-muted">Choose a JPG, PNG or WebP photo up to 2 MB. You can replace or remove it here.</p>
                @error('avatar')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            @if(auth()->user()->avatar_path)<label class="flex min-h-11 items-center gap-2 text-sm text-ink"><input type="checkbox" name="remove_avatar" value="1" class="size-4 rounded border-line text-brand-600">Remove current photo</label>@endif
            <button class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Save photo</button>
        </div>
    </form>

    {{-- Keep availability as a separate form without nesting it inside the profile form. --}}
    <form id="mentor-availability-form" method="POST" action="{{ route('tutor.profile.availability.update') }}" class="hidden">
        @csrf
        @method('PUT')
    </form>

    <form id="mentor-profile-form" method="POST" action="{{ route('tutor.profile.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
            <h3 class="text-lg font-bold text-ink">About you</h3>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="headline" class="mb-1.5 block text-sm font-semibold text-ink">Profile headline</label>
                    <input id="headline" name="headline" value="{{ old('headline', $profile->headline) }}" maxlength="160" placeholder="A short introduction for students" @class(['min-h-11 w-full rounded-xl border px-3 text-sm focus:outline-none focus:ring-2', 'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('headline'), 'border-line focus:border-brand-600 focus:ring-brand-100' => ! $errors->has('headline')]) @if($errors->has('headline')) aria-invalid="true" aria-describedby="headline-error" @endif>
                    @error('headline')<p id="headline-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="qualification" class="mb-1.5 block text-sm font-semibold text-ink">Highest qualification</label>
                    <input id="qualification" name="qualification" value="{{ old('qualification', $profile->qualification) }}" maxlength="160" placeholder="For example, B.Sc. Mathematics" @class(['min-h-11 w-full rounded-xl border px-3 text-sm focus:outline-none focus:ring-2', 'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('qualification'), 'border-line focus:border-brand-600 focus:ring-brand-100' => ! $errors->has('qualification')]) @if($errors->has('qualification')) aria-invalid="true" aria-describedby="qualification-error" @endif>
                    @error('qualification')<p id="qualification-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="experience_years" class="mb-1.5 block text-sm font-semibold text-ink">Teaching experience (years)</label>
                    <input id="experience_years" name="experience_years" type="number" min="0" max="60" required value="{{ old('experience_years', $profile->experience_years) }}" @class(['min-h-11 w-full rounded-xl border px-3 text-sm focus:outline-none focus:ring-2', 'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('experience_years'), 'border-line focus:border-brand-600 focus:ring-brand-100' => ! $errors->has('experience_years')]) @if($errors->has('experience_years')) aria-invalid="true" aria-describedby="experience-years-error" @endif>
                    @error('experience_years')<p id="experience-years-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="about" class="mb-1.5 block text-sm font-semibold text-ink">About your teaching</label>
                    <textarea id="about" name="about" rows="4" maxlength="2500" @class(['w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring-2', 'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('about'), 'border-line focus:border-brand-600 focus:ring-brand-100' => ! $errors->has('about')]) @if($errors->has('about')) aria-invalid="true" aria-describedby="about-error" @endif>{{ old('about', $profile->about) }}</textarea>
                    <p class="mt-1 text-xs text-muted">Share your teaching approach and the subjects you enjoy teaching.</p>
                    @error('about')<p id="about-error" role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
            <h3 class="text-lg font-bold text-ink">Subjects and classes</h3>
            <p class="mt-1 text-sm text-muted">Choose the class, board, stream where applicable, and subject you teach.</p>
            <div x-data="{
                    ...subjectCatalogue(@js($subjectOptions), @js($classLevels->where('group', 'school')->pluck('id')->values())),
                    subjectList: @js($subjects->map(fn ($subject) => ['id' => $subject->id, 'name' => $subject->name])->values()),
                    rows: @js($subjectRows),
                    selectedClasses: @js($selectedClassIds),
                    syncClasses() {
                        const selected = new Set(this.selectedClasses.map(String));
                        this.rows = this.rows.filter((row) => !row.class_level_id || selected.has(String(row.class_level_id)));
                        this.selectedClasses.forEach((id) => {
                            if (!this.rows.some((row) => String(row.class_level_id) === String(id))) {
                                this.rows.push({ subject_id: '', class_level_id: String(id), board_id: '', stream_id: '', key: Date.now() + Number(id) });
                            }
                        });
                    },
                    refreshClasses() {
                        this.selectedClasses = [...new Set(this.rows.map((row) => String(row.class_level_id || '')).filter(Boolean))];
                    }
                }" @class(['mt-4 space-y-3', 'rounded-xl border border-red-300 bg-red-50 p-2' => $errors->has('subjects') || collect($errors->keys())->contains(fn ($key) => str_starts_with($key, 'subjects.'))])>
                <details class="group relative mb-4">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between rounded-xl border border-line bg-white px-3 text-sm font-semibold text-ink focus-visible:outline-brand-600">
                        <span x-text="selectedClasses.length ? selectedClasses.length + ' class level(s) selected' : 'Select class levels you can teach'"></span>
                        <svg class="h-4 w-4 text-brand-700 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z" clip-rule="evenodd"/></svg>
                    </summary>
                    <div class="absolute left-0 right-0 z-20 mt-2 max-h-64 overflow-y-auto rounded-xl border border-line bg-white p-2 shadow-xl">
                        @foreach($classLevels as $level)
                            <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-lg px-3 text-sm text-ink hover:bg-brand-50">
                                <input type="checkbox" value="{{ $level->id }}" x-model="selectedClasses" @change="syncClasses()" class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                                {{ $level->name }}
                            </label>
                        @endforeach
                    </div>
                </details>
                <p class="text-xs text-muted">Choose one or more classes. Add the subjects, board and stream you teach for each selected class below.</p>
                <template x-for="(row, index) in rows" :key="row.key || index">
                    <div class="grid gap-3 rounded-xl border border-line p-3 sm:grid-cols-2 lg:grid-cols-3 sm:items-end">
                        <div>
                            <label :for="'class-' + index" class="mb-1.5 block text-xs font-semibold text-muted">Class level</label>
                            <select :id="'class-' + index" :name="'subjects[' + index + '][class_level_id]'" x-model="row.class_level_id" @change="row.board_id = ''; row.stream_id = ''; row.subject_id = ''; refreshClasses()" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm">
                                <option value="">Select class</option>
                                @foreach($classLevels as $level)<option value="{{ $level->id }}">{{ $level->name }}</option>@endforeach
                            </select>
                        </div>
                        <div x-show="school(row.class_level_id)">
                            <label :for="'board-' + index" class="mb-1.5 block text-xs font-semibold text-muted">Board</label>
                            <select :id="'board-' + index" :name="'subjects[' + index + '][board_id]'" x-model="row.board_id" :disabled="!school(row.class_level_id)" :required="school(row.class_level_id)" @change="row.stream_id = ''; row.subject_id = ''" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm">
                                <option value="">Select board</option>
                                @foreach($boards as $board)<option value="{{ $board->id }}" :disabled="!boardAllowed(row.class_level_id, {{ $board->id }})">{{ $board->name }}</option>@endforeach
                            </select>
                        </div>
                        <div x-show="hasStreams(row.class_level_id, row.board_id)">
                            <label :for="'stream-' + index" class="mb-1.5 block text-xs font-semibold text-muted">Stream</label>
                            <select :id="'stream-' + index" :name="'subjects[' + index + '][stream_id]'" x-model="row.stream_id" :disabled="!hasStreams(row.class_level_id, row.board_id)" :required="hasStreams(row.class_level_id, row.board_id)" @change="row.subject_id = ''" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm">
                                <option value="">Select stream</option>
                                @foreach($streams as $stream)<option value="{{ $stream->id }}" :disabled="!streamAllowed(row.class_level_id, row.board_id, {{ $stream->id }})">{{ $stream->name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label :for="'subject-' + index" class="mb-1.5 block text-xs font-semibold text-muted">Subject</label>
                            <select :id="'subject-' + index" :name="'subjects[' + index + '][subject_id]'" x-model="row.subject_id" :disabled="!row.class_level_id || (school(row.class_level_id) && !row.board_id) || (hasStreams(row.class_level_id, row.board_id) && !row.stream_id)" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm disabled:cursor-not-allowed disabled:bg-[#F6F2FF] disabled:text-muted">
                                <option value="">Select subject</option>
                                <template x-for="subject in subjectList.filter(item => subjectAllowed(item.id, row.class_level_id, row.board_id, row.stream_id))" :key="subject.id">
                                    <option :value="subject.id" x-text="subject.name"></option>
                                </template>
                            </select>
                        </div>
                        <button type="button" @click="rows.splice(index, 1); refreshClasses()" :disabled="rows.length === 1" class="min-h-11 rounded-xl px-3 text-sm font-semibold text-brand-700 hover:bg-brand-50 disabled:cursor-not-allowed disabled:opacity-40">Remove</button>
                    </div>
                </template>
                @foreach($errors->getMessages() as $errorKey => $messages)
                    @if($errorKey === 'subjects' || str_starts_with($errorKey, 'subjects.'))<p role="alert" class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ implode(' ', $messages) }}</p>@endif
                @endforeach
                <button type="button" @click="rows.push({ subject_id: '', class_level_id: selectedClasses[0] || '', board_id: '', stream_id: '', key: Date.now() })" :disabled="rows.length >= 20" class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50 disabled:opacity-50">Add a subject</button>
            </div>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
            <h3 class="text-lg font-bold text-ink">Teaching options and fees</h3>
            <fieldset @class(['mt-4 rounded-xl border p-3', 'border-red-500 bg-red-50' => $errors->has('modes'), 'border-transparent' => ! $errors->has('modes')])>
                <legend class="text-sm font-semibold text-ink">Ways you teach</legend>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach(['home' => 'Home tuition', 'online' => 'Online sessions'] as $value => $label)
                        <label class="flex min-h-11 items-center gap-2 text-sm text-ink"><input type="checkbox" name="modes[]" value="{{ $value }}" @checked(in_array($value, $modes, true)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">{{ $label }}</label>
                    @endforeach
                </div>
                @error('modes')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </fieldset>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="fee_per_minute" class="mb-1.5 block text-sm font-semibold text-ink">Online fee per minute (₹)</label>
                    <input id="fee_per_minute" name="fee_per_minute" type="number" min="1" max="16000" step="0.01" value="{{ old('fee_per_minute', $profile->fee_per_minute) }}" @class(['min-h-11 w-full rounded-xl border px-3 text-sm', 'border-red-500' => $errors->has('fee_per_minute') || $errors->has('rates'), 'border-line' => ! $errors->has('fee_per_minute') && ! $errors->has('rates')])>
                    @error('fee_per_minute')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    @error('rates')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="fee_home_monthly" class="mb-1.5 block text-sm font-semibold text-ink">Home tuition · monthly fee (₹)</label>
                    <input id="fee_home_monthly" name="fee_home_monthly" type="number" min="0" max="1000000" step="1" value="{{ old('fee_home_monthly', $profile->fee_home_monthly) }}" @class(['min-h-11 w-full rounded-xl border px-3 text-sm', 'border-red-500' => $errors->has('fee_home_monthly'), 'border-line' => ! $errors->has('fee_home_monthly')])>
                    @error('fee_home_monthly')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
            <p class="mt-3 text-xs text-muted">Online session totals for 15, 30 and 60 minutes are calculated from your minute fee and rounded to the nearest rupee.</p>
            @if($profile->fee_per_minute === null && $profile->rates->isNotEmpty())
                <p class="mt-2 text-xs text-muted">Your existing session fees remain until you enter a minute fee.</p>
            @endif
                <fieldset class="mt-4">
                    <legend class="mb-1.5 text-sm font-semibold text-ink">Teaching languages</legend>
                    <p class="mb-2 text-xs text-muted">Select the languages you teach in.</p>
                    <input type="hidden" name="languages[]" value="">
                    <div class="flex flex-wrap gap-3">
                        @foreach($languageOptions as $value => $label)
                            <label class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-line px-3 text-sm text-ink">
                                <input type="checkbox" name="languages[]" value="{{ $value }}" @checked(in_array($value, array_map('strtolower', (array) $selectedLanguages), true)) class="accent-brand-600">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    @error('languages')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    @error('languages.*')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </fieldset>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div><h3 class="text-lg font-bold text-ink">Weekly availability</h3><p class="mt-1 text-sm text-muted">Add one regular time window for each day you are available.</p></div>
                <button type="submit" form="mentor-availability-form" class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Save availability</button>
            </div>
            @php($weekdays = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'])
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach($weekdays as $day => $label)
                    <fieldset class="rounded-xl border border-line p-3">
                        <legend class="px-1 text-sm font-semibold text-ink">{{ $label }}</legend>
                        <label class="flex min-h-10 items-center gap-2 text-sm text-muted"><input form="mentor-availability-form" type="checkbox" name="availability[{{ $day }}][enabled]" value="1" @checked(filter_var($availability[$day]['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">Available</label>
                        <div class="mt-2 grid grid-cols-2 gap-2">
                            <div><label for="availability-{{ $day }}-start" class="mb-1 block text-xs text-muted">From</label><input form="mentor-availability-form" id="availability-{{ $day }}-start" type="time" name="availability[{{ $day }}][start_time]" value="{{ $availability[$day]['start_time'] ?? '' }}" class="min-h-10 w-full rounded-lg border border-line px-2 text-sm"></div>
                            <div><label for="availability-{{ $day }}-end" class="mb-1 block text-xs text-muted">Until</label><input form="mentor-availability-form" id="availability-{{ $day }}-end" type="time" name="availability[{{ $day }}][end_time]" value="{{ $availability[$day]['end_time'] ?? '' }}" class="min-h-10 w-full rounded-lg border border-line px-2 text-sm"></div>
                        </div>
                    </fieldset>
                @endforeach
            </div>
            @error('availability')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            @foreach($errors->getMessages() as $errorKey => $messages)
                @if(str_starts_with($errorKey, 'availability.'))<p role="alert" class="mt-2 text-sm text-red-700">{{ implode(' ', $messages) }}</p>@endif
            @endforeach
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
            <h3 class="text-lg font-bold text-ink">Areas served</h3>
            <p class="mt-1 text-sm text-muted">Select the Navi Mumbai areas where you can teach in person.</p>
            <div @class(['mt-3 grid gap-2 rounded-xl sm:grid-cols-2 lg:grid-cols-3', 'border border-red-300 bg-red-50 p-2' => $errors->has('locality_ids')])>
                @foreach($localities as $locality)
                    <label class="flex min-h-11 items-center gap-2 rounded-xl border border-line px-3 text-sm text-ink"><input type="checkbox" name="locality_ids[]" value="{{ $locality->id }}" @checked(in_array($locality->id, $selectedLocalities)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">{{ $locality->name }}</label>
                @endforeach
            </div>
            @error('locality_ids')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
        </section>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs leading-5 text-muted">Save your profile details first. Documents are optional; submit them for review to receive the iDelta Verified badge.</p>
            @if($profile->verification_status === 'pending')
                <button type="button" disabled class="min-h-12 cursor-not-allowed rounded-xl bg-[#F6F2FF] px-6 font-bold text-muted">Under review</button>
            @else
                <button type="submit" class="min-h-12 rounded-xl bg-brand-600 px-6 font-bold text-white hover:bg-brand-700">Save profile</button>
            @endif
        </div>
    </form>

    @php($requiredDocuments = ['identity_document' => 'Identity document', 'qualification_document' => 'Qualification document', 'teaching_certificate' => 'Teaching certificate (optional)'])
    @php($documentGuidance = [
        'identity_document' => 'Passport, driving licence, voter ID, PAN card, or masked Aadhaar.',
        'qualification_document' => 'Degree or diploma certificate, or final marksheet.',
        'teaching_certificate' => 'Optional: B.Ed, D.El.Ed, CTET/TET, or teaching course certificate.',
    ])
    <section id="verification-documents" class="mt-5 scroll-mt-24 rounded-2xl border border-line bg-white p-5 sm:p-7">
        <h3 class="text-lg font-bold text-ink">Verification documents</h3>
        <p class="mt-1 text-sm text-muted">Documents are optional. Approved identity and qualification documents earn the iDelta Verified badge. Files are private to the review team. PDF, JPG, or PNG up to 5 MB.</p>
        <p class="mt-2 text-xs leading-5 text-muted">Upload only these documents. No bank details, passwords, or other people’s documents.</p>
        <div class="mt-4 space-y-3">
            @foreach($requiredDocuments as $type => $label)
                @php($document = $profile->documents->firstWhere('type', $type))
                <div class="rounded-xl border border-line p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div><p class="font-semibold text-ink">{{ $label }}</p><p class="mt-1 text-xs leading-5 text-muted">{{ $document ? 'Uploaded · awaiting or completed review' : 'Optional · upload to get verified' }}</p><p class="mt-2 max-w-3xl text-sm leading-5 text-muted">{{ $documentGuidance[$type] }}</p>@error($type)<p role="alert" class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>@enderror</div>
                        @if($document)<x-status-pill :status="$document->status" />@endif
                    </div>
                    <form method="POST" action="{{ route('tutor.profile.documents.store') }}" enctype="multipart/form-data" class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end">
                        @csrf
                        <input type="hidden" name="type" value="{{ $type }}">
                        <div class="min-w-0 flex-1"><label for="document-{{ $type }}" class="mb-1 block text-xs font-semibold text-muted">{{ $document ? 'Replace file' : 'Choose file' }}</label><input id="document-{{ $type }}" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required class="block min-h-11 w-full rounded-xl border border-line text-sm file:mr-3 file:min-h-11 file:border-0 file:bg-[#F6F2FF] file:px-3 file:font-semibold file:text-brand-700"></div>
                        <button type="submit" class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">{{ $document ? 'Replace document' : 'Upload document' }}</button>
                    </form>
                    @error('document')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </div>
    </section>

    <section class="mt-5 flex flex-col gap-3 rounded-2xl border border-line bg-white p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div><h3 class="font-bold text-ink">Submit for review</h3><p class="mt-1 text-sm text-muted">Documents are optional for profile review. Upload identity and qualification documents to request iDelta Verified status.</p></div>
        @if($profile->verification_status === 'pending')
            <button type="button" disabled class="min-h-11 cursor-not-allowed rounded-xl bg-[#F6F2FF] px-4 text-sm font-semibold text-muted">Under review</button>
        @elseif($profile->verification_status === 'approved')
            <button type="button" disabled class="min-h-11 cursor-not-allowed rounded-xl bg-[#F6F2FF] px-4 text-sm font-semibold text-muted">Approved</button>
        @else
            <button type="submit" form="mentor-profile-form" name="submit_for_review" value="1" class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Save and submit for review</button>
        @endif
    </section>
</x-layouts.tutor>
