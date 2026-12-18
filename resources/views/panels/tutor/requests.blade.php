<x-layouts.tutor title="Mentor requests">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <h2 class="mb-4 text-xl font-bold text-ink">Student requests</h2>
        @include('panels.tutor.partials.requests-list', ['requests' => $requests ?? collect()])
        @if($requests)
            <div class="mt-5">{{ $requests->links() }}</div>
        @endif
    </section>
</x-layouts.tutor>
