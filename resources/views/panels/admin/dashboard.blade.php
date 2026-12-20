<x-layouts.admin title="Admin dashboard">
    <section class="rounded-2xl bg-[#2A0F63] p-6 text-white sm:p-8">
        <p class="text-sm font-semibold text-[#EDE5FF]">Administration workspace</p>
        <h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">Project overview</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-[#EDE5FF]">
            Monitor platform activity and review items that need your attention.
        </p>
    </section>

    <section class="mt-6" aria-label="Platform metrics">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($metrics as $metric)
                <a href="{{ route($metric['route']) }}"
                    class="rounded-2xl border border-line bg-white p-5 shadow-sm transition-transform hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-brand-600">
                    <p class="text-sm font-semibold text-muted">{{ $metric['label'] }}</p>
                    <p class="mt-2 text-3xl font-extrabold text-ink">{{ number_format($metric['value']) }}</p>
                    <p class="mt-3 text-xs font-semibold text-brand-700">View records →</p>
                </a>
            @endforeach
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]">
        <section class="min-w-0 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <h3 class="text-lg font-bold text-ink">Recent requests</h3>
            <p class="mt-1 text-sm text-muted">Latest student requests across the platform.</p>
            <div class="mt-4">
                @forelse($recentRequests as $item)
                    <a href="{{ route('admin.requests.show', $item) }}"
                        class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-3 py-4 {{ in_array($item->status, ['new', 'awaiting_tutor'], true) ? 'rounded-xl bg-brand-50' : '' }}">
                        <span class="min-w-0">
                            <span class="block break-words font-semibold text-ink">{{ $item->subject?->name ?? 'Request' }}</span>
                            <span class="mt-1 block text-sm text-muted">
                                {{ $item->student?->name ?? 'Student' }} · {{ $item->created_at?->format('j M Y') }}
                            </span>
                        </span>
                        <x-status-pill :status="$item->status" />
                    </a>
                @empty
                    <p class="rounded-xl border border-dashed border-line bg-[#F6F2FF] p-4 text-sm text-muted">
                        No requests have been submitted yet.
                    </p>
                @endforelse
            </div>
            <a href="{{ route('admin.requests') }}" class="mt-3 inline-block text-sm font-semibold text-brand-700 hover:underline">
                View all requests →
            </a>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
            <h3 class="text-lg font-bold text-ink">Needs attention</h3>
            <p class="mt-1 text-sm text-muted">Open the relevant queue to review each item.</p>
            <div class="mt-4 space-y-3">
                @foreach($attention as $item)
                    <a href="{{ route($item['route'], $item['filters']) }}"
                        class="flex items-center justify-between gap-3 rounded-xl p-4 {{ $item['count'] ? 'border border-brand-200 bg-brand-100 hover:bg-brand-200' : 'bg-brand-50 hover:bg-brand-100' }}">
                        <span class="text-sm font-semibold text-ink">{{ $item['label'] }}</span>
                        <span class="rounded-full bg-white px-3 py-1 text-sm font-bold text-brand-700">{{ $item['count'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    <section class="mt-6 rounded-2xl border border-line bg-white p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-lg font-bold text-ink">Recent admin activity</h3><p class="mt-1 text-sm text-muted">Important changes made in the administration workspace.</p></div><a href="{{ route('admin.activity') }}" class="text-sm font-semibold text-brand-700 hover:underline">Open activity log</a></div>
        <div class="mt-4 divide-y divide-line">
            @forelse($recentActivity as $item)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3"><div><p class="font-semibold text-ink">{{ str($item->action)->replace('.', ' · ')->replace('_', ' ')->title() }}</p><p class="mt-1 text-sm text-muted">{{ $item->actor?->name ?? 'System' }} · {{ $item->created_at?->timezone(config('app.timezone'))->format('j M Y · g:i A') }}</p></div><span class="text-xs text-muted">{{ $item->target_type ? class_basename($item->target_type).($item->target_id ? ' #'.$item->target_id : '') : '' }}</span></div>
            @empty
                <p class="py-4 text-sm text-muted">No admin actions recorded yet.</p>
            @endforelse
        </div>
    </section>
</x-layouts.admin>
