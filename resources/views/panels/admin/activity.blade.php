<x-layouts.admin title="Activity log">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
        <h2 class="text-2xl font-extrabold text-ink">Admin activity</h2>
        <p class="mt-1 text-sm text-muted">Recorded administration actions and account changes.</p>
        <form method="GET" action="{{ route('admin.activity') }}" class="mt-5 grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,auto)_auto_auto] sm:items-end">
            <div><label for="q" class="block text-sm font-semibold text-ink">Search action or admin</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 min-h-11 w-full rounded-xl border border-line px-3 text-sm focus:outline-brand-600"></div>
            <div><label for="action" class="block text-sm font-semibold text-ink">Action type</label><select id="action" name="action" class="mt-1 min-h-11 w-full rounded-xl border border-line bg-white px-3 text-sm focus:outline-brand-600"><option value="">All actions</option>@foreach($actions as $action)<option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ str($action)->replace('.', ' · ')->replace('_', ' ')->title() }}</option>@endforeach</select></div>
            <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Filter</button><a href="{{ route('admin.activity') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-3 text-sm font-semibold text-brand-700 hover:bg-brand-50">Clear</a>
        </form>
        <div class="mt-6 space-y-3">
            @forelse($logs as $log)
                <article class="rounded-xl border border-line p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><h3 class="font-bold text-ink">{{ str($log->action)->replace('.', ' · ')->replace('_', ' ')->title() }}</h3><p class="mt-1 text-sm text-muted">{{ $log->actor?->name ?? 'System' }} · {{ $log->created_at?->timezone(config('app.timezone'))->format('j M Y · g:i A') }}@if($log->ip) · {{ $log->ip }}@endif</p></div>@if($log->target_type)<span class="rounded-full bg-[#F6F2FF] px-3 py-1 text-xs font-semibold text-muted">{{ class_basename($log->target_type) }}{{ $log->target_id ? ' #'.$log->target_id : '' }}</span>@endif</div>
                    @if($log->meta)<dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">@foreach($log->meta as $key => $value)<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">{{ str($key)->replace('_', ' ') }}</dt><dd class="mt-0.5 break-words text-ink">{{ is_scalar($value) ? ($value === '' ? '—' : $value) : json_encode($value) }}</dd></div>@endforeach</dl>@endif
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-line bg-[#F6F2FF] p-5 text-sm text-muted">No administration actions have been recorded yet.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $logs->links() }}</div>
    </section>
</x-layouts.admin>
