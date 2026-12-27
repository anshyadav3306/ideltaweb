<x-layouts.tutor title="Invite a student to a session">
    <section class="mx-auto max-w-3xl rounded-2xl border border-line bg-white p-5 sm:p-7">
        <a href="{{ route('tutor.sessions') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Back to sessions</a>
        <h2 class="mt-4 text-2xl font-bold text-ink">Invite a student to an online session</h2>
        <p class="mt-1 text-sm text-muted">The student must accept and pay before the session is confirmed and the meeting link is available.</p>
        @if($errors->any())<div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif
        @if($students->isEmpty())
            <div class="mt-5 rounded-xl border border-dashed border-line bg-brand-50 p-4 text-sm text-muted">You can invite students who have already sent you a request. No connected students were found yet.</div>
        @elseif($offerings->isEmpty())
            <div class="mt-5 rounded-xl border border-dashed border-line bg-brand-50 p-4 text-sm text-muted">Add a subject and class to your mentor profile before creating a session invitation.</div>
        @else
            <form method="POST" action="{{ route('tutor.sessions.invitations.store') }}" class="mt-5 space-y-4">
                @csrf
                <div><label for="student_id" class="mb-1 block text-sm font-semibold text-ink">Student</label><select id="student_id" name="student_id" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose a student</option>@foreach($students as $student)<option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>{{ $student->name }}</option>@endforeach</select></div>
                <div><label for="subject_class" class="mb-1 block text-sm font-semibold text-ink">Subject and class</label><select id="subject_class" name="subject_class" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">Choose what you will teach</option>@foreach($offerings as $offering)<option value="{{ $offering->subject_id }}|{{ $offering->class_level_id }}" @selected(old('subject_class') === $offering->subject_id.'|'.$offering->class_level_id)>{{ $offering->subject_name }} · {{ $offering->class_name }}</option>@endforeach</select></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label for="starts_at" class="mb-1 block text-sm font-semibold text-ink">Date and time</label><input id="starts_at" name="starts_at" type="datetime-local" required min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" value="{{ old('starts_at') }}" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm"></div>
                    <div><label for="duration_minutes" class="mb-1 block text-sm font-semibold text-ink">Duration</label><select id="duration_minutes" name="duration_minutes" required class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm">@foreach([30,45,60,90,120] as $minutes)<option value="{{ $minutes }}" @selected((int) old('duration_minutes', 60) === $minutes)>{{ $minutes }} minutes</option>@endforeach</select></div>
                </div>
                <div><label for="quoted_fee" class="mb-1 block text-sm font-semibold text-ink">Session fee (₹)</label><input id="quoted_fee" name="quoted_fee" type="number" min="1" max="100000" step="1" required value="{{ old('quoted_fee') }}" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm"><p class="mt-1 text-xs text-muted">This is the amount the student will pay through iDelta.</p></div>
                <div><label for="meeting_link" class="mb-1 block text-sm font-semibold text-ink">Google Meet or Zoom link</label><input id="meeting_link" name="meeting_link" type="url" inputmode="url" placeholder="https://..." required value="{{ old('meeting_link') }}" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm"><p class="mt-1 text-xs text-muted">Create the meeting in Meet or Zoom, then paste its HTTPS link here.</p></div>
                <div><label for="message" class="mb-1 block text-sm font-semibold text-ink">Message for student (optional)</label><textarea id="message" name="message" rows="3" maxlength="500" class="w-full rounded-xl border border-line px-3 py-2 text-sm">{{ old('message') }}</textarea></div>
                <button class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Send session invitation</button>
            </form>
        @endif
    </section>
</x-layouts.tutor>
