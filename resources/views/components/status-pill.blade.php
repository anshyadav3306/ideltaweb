@props(['status', 'label' => null])
@php
    $presentation = \App\Support\StatusPresentation::for($status);
    $text = $label ?? $presentation['label'];
@endphp
<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold', $presentation['classes']]) }}>
    {{ $text }}
</span>
