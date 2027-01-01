<x-layouts.admin :title="$title">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
        <h2 class="text-2xl font-extrabold text-ink">{{ $title }}</h2>
        <p class="mt-1 text-sm text-muted">{{ $description }}</p>
        @if(($filters['queue'] ?? null) === 'open')
            <p class="mt-3 inline-flex rounded-full bg-brand-100 px-3 py-1 text-sm font-semibold text-brand-800">Showing open enquiries</p>
        @endif

        <form method="GET" action="{{ route($route) }}" class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="q" class="block text-sm font-semibold text-ink">Search</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search records"
                    class="mt-1 min-h-11 w-full rounded-xl border border-line px-3 text-sm focus:outline-brand-600">
            </div>
            @if($statuses)
                <div>
                    <label for="status" class="block text-sm font-semibold text-ink">Status</label>
                    <select id="status" name="status" class="mt-1 min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm focus:outline-brand-600">
                        <option value="">All statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                                {{ str($status)->replace('_', ' ')->title() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if($extraFilters)
                <div>
                    <label for="assignment" class="block text-sm font-semibold text-ink">Assignment</label>
                    <select id="assignment" name="assignment" class="mt-1 min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm focus:outline-brand-600">
                        <option value="">All assignments</option>
                        @foreach($extraFilters as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['assignment'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Apply filters</button>
            <a href="{{ route($route) }}" class="min-h-11 rounded-xl px-3 py-3 text-sm font-semibold text-brand-700 hover:bg-brand-50">Clear</a>
        </form>

        <div class="mt-6">
            @forelse($records as $record)
                <a href="{{ $record['url'] }}"
                    class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-3 py-4 {{ in_array($record['status'] ?? '', ['new', 'pending', 'awaiting_tutor'], true) ? 'rounded-xl bg-brand-50' : '' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        @if(!empty($record['user_id']))
                            <x-avatar :name="$record['title']" :photo="$record['photo'] ?? null" :user-id="$record['user_id']" size="h-12 w-12" />
                        @endif
                        <span class="min-w-0">
                            <span class="block break-words font-semibold text-ink">{{ $record['title'] }}</span>
                            <span class="mt-1 block break-all text-sm text-muted">{{ $record['subtitle'] }}</span>
                        </span>
                    </span>
                    @if($record['status'])
                        <x-status-pill :status="$record['status']" />
                    @endif
                </a>
            @empty
                <p class="rounded-xl border border-dashed border-line bg-[#F6F2FF] p-4 text-sm text-muted">
                    No matching records found.
                </p>
            @endforelse
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </section>
</x-layouts.admin>
