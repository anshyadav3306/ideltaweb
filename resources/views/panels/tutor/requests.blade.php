<x-layouts.tutor title="Mentor requests">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <h2 class="text-xl font-bold text-ink">Student requests</h2>
        <p class="mt-1 text-sm text-muted">Review, filter, and respond to requests sent to your profile.</p>
        <form method="GET" class="mt-4 grid gap-3 rounded-xl bg-[#F6F2FF] p-4 sm:grid-cols-[1fr_10rem_10rem_auto] sm:items-end">
            <div><label for="request-search" class="mb-1 block text-sm font-semibold text-ink">Search student or subject</label><input id="request-search" name="q" type="search" value="{{ request('q') }}" class="min-h-11 w-full rounded-xl border border-line px-3 text-sm"></div>
            <div><label for="request-status" class="mb-1 block text-sm font-semibold text-ink">Status</label><select id="request-status" name="status" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">All</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>@endforeach</select></div>
            <div><label for="request-type" class="mb-1 block text-sm font-semibold text-ink">Request type</label><select id="request-type" name="type" class="min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm"><option value="">All types</option>@foreach($types as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ str($type)->replace('_', ' ')->title() }}</option>@endforeach</select></div>
            <button class="min-h-11 rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-white">Filter</button>
        </form>
        @include('panels.tutor.partials.requests-list', ['requests' => $requests ?? collect()])
        @if($requests)
            <div class="mt-5">{{ $requests->links() }}</div>
        @endif
    </section>
</x-layouts.tutor>
