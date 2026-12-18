<ul class="divide-y divide-line">
    @forelse($requests as $item)
        <li class="py-3">
            <a href="{{ route('tutor.requests.show', $item) }}" class="flex flex-wrap items-center justify-between gap-2 rounded-lg focus-visible:outline-brand-600">
                <span class="min-w-0">
                    <span class="block break-words font-semibold text-ink">
                        {{ $item->subject?->name ?? 'Request' }} · {{ $item->classLevel?->name }}
                    </span>
                    <span class="mt-1 block text-sm text-muted">
                        {{ $item->student?->name ?? 'Student' }} · {{ $item->created_at?->format('j M Y') }}
                    </span>
                </span>
                <x-status-pill :status="$item->status" />
            </a>
        </li>
    @empty
        <li class="rounded-xl border border-dashed border-line bg-[#F6F2FF] p-4 text-sm text-muted">No requests to show yet. New requests will appear here.</li>
    @endforelse
</ul>
