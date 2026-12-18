@props(['tabs', 'active' => 0])
<div x-data="{ active: {{ (int) $active }} }">
    <div role="tablist" class="flex flex-wrap gap-1 border-b border-line" aria-label="Sections">
        @foreach($tabs as $index => $tab)
            <button id="tab-{{ $index }}" role="tab" type="button" :aria-selected="active === {{ $index }}" aria-controls="panel-{{ $index }}" @click="active = {{ $index }}" class="min-h-11 rounded-t-lg px-4 text-sm font-semibold text-muted hover:bg-brand-50 focus-visible:outline-brand-600" :class="active === {{ $index }} ? 'border-b-2 border-brand-600 text-brand-700' : ''">{{ $tab }}</button>
        @endforeach
    </div>
    {{ $slot }}
</div>
