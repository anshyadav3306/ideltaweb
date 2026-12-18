<ul class="divide-y divide-line">
    @forelse($sessions as $item)
        <li class="py-3">
            <p class="font-semibold text-ink">{{ $item->enquiry?->subject?->name ?? 'Session' }}</p>
            <p class="mt-1 text-sm text-muted">
                {{ $item->student?->name ?? 'Student' }} · {{ $item->starts_at?->format('j M Y · g:i A') ?? 'Time not set' }}
            </p>
            <x-status-pill :status="$item->status" class="mt-2" />
            @if($item->meeting_link && parse_url($item->meeting_link, PHP_URL_SCHEME) === 'https')
                <a href="{{ $item->meeting_link }}" target="_blank" rel="noopener noreferrer" class="ml-2 text-sm font-semibold text-brand-700 underline">Open session link</a>
            @endif
        </li>
    @empty
        <li class="rounded-xl border border-dashed border-line bg-[#F6F2FF] p-4 text-sm text-muted">No sessions to show yet. Accepted requests will appear here.</li>
    @endforelse
</ul>
