@props(['name'])
@php
    $paths = [
        'overview' => 'M3 3h8v8H3z M13 3h8v5h-8z M13 10h8v11h-8z M3 13h8v8H3z',
        'mentors' => 'M12 3l9 5-9 5-9-5 9-5z M6 10v6c3 4 9 4 12 0v-6',
        'students' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M20 21v-2a4 4 0 0 0-3-4 M16 3a4 4 0 0 1 0 8',
        'requests' => 'M4 5h16v12H8l-4 4V5z M8 9h8 M8 13h5',
        'sessions' => 'M4 6h16v15H4z M8 3v6 M16 3v6 M4 11h16',
        'payments' => 'M3 7h18v13H3z M3 10h18 M7 15h4 M6 4h12',
        'reviews' => 'M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z',
        'messages' => 'M3 5h18v14H3z M3 6l9 7 9-7',
        'notifications' => 'M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21a2 2 0 0 0 4 0',
        'settings' => 'M4 7h16 M4 17h16 M8 4v6 M16 14v6',
    ];
@endphp
<svg {{ $attributes->class(['h-5 w-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] ?? '' }}" />
</svg>
