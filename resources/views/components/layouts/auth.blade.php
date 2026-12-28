@props(['title'])
<!doctype html>
<html lang="en"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · iDelta</title><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1"><link rel="shortcut icon" href="{{ asset('favicon.svg') }}?v=1"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head><body class="min-h-screen bg-[#FAF8FF] font-sans text-ink antialiased">
    <header class="border-b border-line bg-white"><div class="mx-auto flex min-h-16 max-w-6xl items-center justify-between px-4 sm:px-6"><a href="{{ route('home') }}" class="text-xl font-extrabold text-[#2A0F63]">iDelta</a><a href="{{ route('home') }}" class="text-sm font-semibold text-brand-700 hover:underline">Back to iDelta</a></div></header>
    <main class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-6xl items-start justify-center px-4 py-8 sm:items-center sm:px-6 sm:py-12">{{ $slot }}</main>
<x-toast />
</body></html>
