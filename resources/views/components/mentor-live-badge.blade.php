@props(['live' => false])

@if($live)
    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold" style="border: 1px solid #a7e1c2; background-color: #e7f7ee; color: #116b3a" role="status" aria-label="Mentor is live" title="Live now">
        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 1.5a8.5 8.5 0 100 17 8.5 8.5 0 000-17zm4.16 6.06a.75.75 0 10-1.12-.99l-3.75 4.25-1.33-1.33a.75.75 0 00-1.06 1.06l1.9 1.9a.75.75 0 001.09-.03l4.27-4.86z" clip-rule="evenodd"/></svg>
        <span>Live</span>
    </span>
@endif
