<div x-data="{ open: false, message: '', kind: 'status' }" @toast.window="message = $event.detail.message; kind = $event.detail.kind || 'status'; open = true; setTimeout(() => open = false, 5000)" x-cloak class="fixed inset-x-4 bottom-20 z-50 mx-auto max-w-md md:bottom-6">
    <div x-show="open" x-transition:enter="motion-transition" x-transition:enter-start="motion-from" x-transition:enter-end="motion-to" x-transition:leave="motion-transition" x-transition:leave-start="motion-to" x-transition:leave-end="motion-from" role="status" aria-live="polite" class="rounded-2xl border border-line bg-white px-4 py-3 text-sm font-semibold text-ink shadow-xl">
        <span x-text="message"></span><button type="button" class="ml-4 text-brand-700 underline" @click="open = false">Dismiss</button>
    </div>
</div>
