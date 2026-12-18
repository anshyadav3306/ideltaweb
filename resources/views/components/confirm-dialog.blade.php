@props(['title', 'message', 'action', 'confirmLabel' => 'Confirm'])
<div x-data>
    <button type="button" @click="$refs.confirm.showModal()" class="rounded-xl border border-line px-4 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">{{ $slot->isEmpty() ? 'Continue' : $slot }}</button>
    <dialog x-ref="confirm" @keydown.escape="$refs.confirm.close()" class="motion-dialog w-[min(92vw,32rem)] rounded-2xl border border-line p-0 text-ink shadow-xl backdrop:bg-[#1B1836]/50">
        <form method="POST" action="{{ $action }}" class="p-6">@csrf
            <h2 class="text-lg font-bold">{{ $title }}</h2><p class="mt-2 text-sm leading-6 text-muted">{{ $message }}</p>
            <div class="mt-6 flex justify-end gap-3"><button type="button" @click="$refs.confirm.close()" class="min-h-11 rounded-xl border border-line px-4 text-sm font-semibold text-ink">Cancel</button><button class="min-h-11 rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">{{ $confirmLabel }}</button></div>
        </form>
    </dialog>
</div>
