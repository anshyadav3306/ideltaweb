@props(['title', 'trigger' => 'Open dialog'])
<div x-data>
    <button type="button" @click="$refs.dialog.showModal()" class="rounded-xl border border-line px-4 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">{{ $trigger }}</button>
    <dialog x-ref="dialog" @keydown.escape="$refs.dialog.close()" class="motion-dialog w-[min(92vw,36rem)] rounded-2xl border border-line p-0 text-ink shadow-xl backdrop:bg-[#1B1836]/50">
        <div class="flex items-center justify-between border-b border-line p-5"><h2 class="text-lg font-bold">{{ $title }}</h2><button type="button" aria-label="Close dialog" @click="$refs.dialog.close()" class="rounded-lg p-2 text-muted hover:bg-brand-50">×</button></div>
        <div class="p-5">{{ $slot }}</div>
    </dialog>
</div>
