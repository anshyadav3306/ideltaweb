@props(['name', 'label', 'type' => 'text', 'required' => false, 'autocomplete' => null, 'help' => null])
@php($errorId = $name.'-error')
<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-semibold text-ink">{{ $label }}@if($required)<span aria-hidden="true"> *</span>@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name) }}"
        @if($required) required @endif @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
        {{ $attributes->class(['min-h-11 w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-muted focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100']) }}>
    @if($help)<p class="text-xs text-muted">{{ $help }}</p>@endif
    @error($name)<p id="{{ $errorId }}" class="text-sm font-medium text-brand-800" role="alert">{{ $message }}</p>@enderror
</div>
