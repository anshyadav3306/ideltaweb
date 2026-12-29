@props(['show' => false, 'label' => 'Payment needs attention'])

@if($show)
    <span class="ml-2 inline-block h-2.5 w-2.5 flex-none rounded-full align-middle" style="background-color: #dc2626" role="status" aria-label="{{ $label }}"></span>
@endif
