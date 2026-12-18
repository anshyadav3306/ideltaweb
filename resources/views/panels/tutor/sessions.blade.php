<x-layouts.tutor title="Mentor sessions">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <h2 class="mb-4 text-xl font-bold text-ink">Sessions</h2>
        @include('panels.tutor.partials.sessions-list', ['sessions' => $sessions ?? collect()])
        @if($sessions)
            <div class="mt-5">{{ $sessions->links() }}</div>
        @endif
    </section>
</x-layouts.tutor>
