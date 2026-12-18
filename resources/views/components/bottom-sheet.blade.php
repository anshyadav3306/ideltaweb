@props(['title', 'trigger' => 'Open options'])
<div x-data>
    <button type="button" @click="$refs.sheet.showModal()" class="rounded-xl border border-line px-4 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">{{ $trigger }}</button>
    <dialog x-ref="sheet" @keydown.escape="$refs.sheet.close()" class="motion-dialog bottom-sheet fixed inset-x-0 bottom-0 m-0 max-h-[85vh] w-full rounded-t-3xl border-0 p-0 text-ink shadow-xl backdrop:bg-[#1B1836]/50 md:inset-0 md:m-auto md:max-w-lg md:rounded-2xl">
        <div class="flex items-center justify-between border-b border-line p-5"><h2 class="text-lg font-bold">{{ $title }}</h2><button type="button" aria-label="Close sheet" @click="$refs.sheet.close()" class="rounded-lg p-2 text-muted hover:bg-brand-50">×</button></div>
        <div class="max-h-[70vh] overflow-y-auto p-5">{{ $slot }}</div>
    </dialog>
</div>
