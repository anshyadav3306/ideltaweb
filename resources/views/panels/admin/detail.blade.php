<x-layouts.admin :title="$title">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route($backRoute) }}" class="text-sm font-semibold text-brand-700 hover:underline">← Back to list</a>
        <section class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="break-words text-2xl font-extrabold text-ink">{{ $name }}</h2>
                @if($status)<x-status-pill :status="$status" />@endif
            </div>
            <dl class="mt-5 divide-y divide-line">
                @foreach($fields as $label => $value)
                    <div class="py-3">
                        <dt class="text-sm font-semibold text-muted">{{ $label }}</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-ink">{{ $value ?? 'Not specified' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
</x-layouts.admin>
