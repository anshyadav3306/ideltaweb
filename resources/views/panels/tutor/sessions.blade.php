<x-layouts.tutor title="Mentor sessions">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-3"><div><h2 class="text-xl font-bold text-ink">Sessions</h2>
        <p class="mt-1 text-sm text-muted">Review appointments, invite a connected student, and update sessions.</p></div>
        <a href="{{ route('tutor.sessions.create') }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Create session</a></div>
        <nav aria-label="Session views" class="mt-4 flex flex-wrap items-center gap-2 border-b border-line pb-3">
            @foreach(['upcoming' => 'Upcoming', 'past' => 'Past'] as $key => $label)
                <a href="{{ route('tutor.sessions', ['view' => $key]) }}" @class(['inline-flex min-h-11 items-center justify-center rounded-xl px-4 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600', $view === $key ? 'bg-brand-600 text-white' : 'text-muted hover:bg-brand-50 hover:text-brand-700']) @if($view === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        @if($errors->any())<div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif
        @include('panels.tutor.partials.sessions-list', ['sessions' => $sessions ?? collect()])
        @if($sessions)
            <div class="mt-5">{{ $sessions->links() }}</div>
        @endif
    </section>
</x-layouts.tutor>
