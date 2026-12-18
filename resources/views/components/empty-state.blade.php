@props(['title', 'description', 'action' => null, 'href' => null])
<section {{ $attributes->class(['rounded-2xl border border-dashed border-line bg-white px-6 py-10 text-center']) }}>
    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-100 text-brand-700" aria-hidden="true">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-5l-5 4v-4z"/></svg>
    </div>
    <h2 class="text-lg font-bold text-ink">{{ $title }}</h2>
    <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-muted">{{ $description }}</p>
    @if($action && $href)
        <a href="{{ $href }}" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">{{ $action }}</a>
    @endif
    {{ $slot }}
</section>
