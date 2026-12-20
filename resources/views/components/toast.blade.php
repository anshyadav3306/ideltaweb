@props(['message' => null, 'kind' => 'status'])
@php
    if ($errors->any()) {
        $message = 'Please check the highlighted fields and try again.';
        $kind = 'error';
    } else {
        $message ??= session('status') ?? session('callback_status');
    }
@endphp
<div x-data="{
        open: false, message: @js($message), kind: @js($kind), timer: null,
        show(message, kind = 'status') {
            if (!message) return;
            this.message = message; this.kind = kind; this.open = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.open = false, 6500);
        }
     }"
     x-init="show(message, kind)" @toast.window="show($event.detail.message, $event.detail.kind || 'status')"
     x-cloak class="pointer-events-none fixed inset-x-4 top-4 z-[100] mx-auto max-w-md">
    <div x-show="open" x-transition.opacity role="status" aria-live="polite"
         class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-brand-200 bg-white px-4 py-3 text-sm font-semibold text-ink shadow-xl">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700" aria-hidden="true">
            <span x-text="kind === 'error' ? '!' : '✓'"></span>
        </span>
        <span class="flex-1 pt-1" x-text="message">{{ $message }}</span>
        <button type="button" @click="open = false" aria-label="Dismiss message" class="rounded-lg px-2 py-1 text-lg text-muted">×</button>
    </div>
</div>
@if($message)
    <noscript><p role="status" class="m-4 rounded-xl bg-brand-100 p-3 text-sm font-semibold text-brand-800">{{ $message }}</p></noscript>
@endif
