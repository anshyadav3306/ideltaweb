@props(['live' => false])

@if($live)
    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold" style="border: 1px solid #a7e1c2; background-color: #e7f7ee; color: #116b3a" role="status" aria-label="Mentor is live">
        <span class="h-2 w-2 rounded-full" style="background-color: #10b981" aria-hidden="true"></span>
        Live
    </span>
@endif
