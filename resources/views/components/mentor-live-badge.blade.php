@props(['live' => false])

@if($live)
    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800" role="status" aria-label="Mentor is live">
        <span class="h-2 w-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
        Live
    </span>
@endif
