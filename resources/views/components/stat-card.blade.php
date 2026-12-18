@props(['label', 'value', 'description' => null, 'icon' => null])
<section class="rounded-2xl border border-line bg-white p-5 shadow-sm" aria-label="{{ $label }}">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h2 class="text-sm font-semibold text-muted">{{ $label }}</h2>
            <p class="mt-2 text-2xl font-extrabold text-ink">{{ $value }}</p>
            @if($description)<p class="mt-1 text-sm text-muted">{{ $description }}</p>@endif
        </div>
        @if($icon)<span class="rounded-xl bg-brand-100 p-3 text-brand-600" aria-hidden="true">{{ $icon }}</span>@endif
    </div>
</section>
