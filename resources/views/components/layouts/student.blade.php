@props(['title' => 'Student dashboard'])
@php
    $hasPendingPayment = auth()->user()->bookings()
        ->whereIn('status', ['scheduled', 'awaiting_payment'])
        ->where(fn ($future) => $future->where('starts_at', '>', now())->orWhere('schedule_ends_at', '>', now()))
        ->where(fn ($payment) => $payment->where(fn ($awaiting) => $awaiting->where('status', 'awaiting_payment')->where('quoted_fee', '>', 0))
            ->orWhereHas('payment', fn ($record) => $record->whereIn('status', ['created', 'authorized'])))
        ->exists();
@endphp
<!doctype html>
<html lang="en"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · iDelta</title><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1"><link rel="shortcut icon" href="{{ asset('favicon.svg') }}?v=1"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head><body class="min-h-screen bg-[#FAF8FF] font-sans text-ink antialiased">
<div class="min-h-screen lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
    <aside class="hidden min-h-screen flex-col bg-[#F6F2FF] px-4 py-6 lg:flex">
        <a href="{{ route('student.dashboard') }}" class="mb-8 flex items-center gap-3 px-3 text-xl font-extrabold text-[#2A0F63]">iDelta <span class="rounded-full bg-brand-100 px-2 py-1 text-xs font-semibold text-brand-800">Student</span></a>
        <nav aria-label="Student navigation" class="space-y-1">
            <a href="{{ route('home') }}" class="flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-ink hover:bg-brand-100">Home</a>
            <a href="{{ route('student.dashboard') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('student.dashboard') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Dashboard</a>
            <a href="{{ route('student.sessions.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('student.sessions.*', 'student.requests.*', 'student.reviews.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>My Sessions</a>
            <a href="{{ route('student.payments.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('student.payments.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Payments<x-pending-payment-dot :show="$hasPendingPayment" /></a>
            <a href="{{ route('student.mentors.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('student.mentors.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>My Mentors</a>
            <a href="{{ route('student.bookmarks.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('student.bookmarks.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Bookmarks</a>
            <a href="{{ route('student.profile') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('student.profile*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Profile</a>
        </nav>
        <p class="mt-auto px-3 text-xs text-muted">iDelta · Navi Mumbai</p>
    </aside>
    <div class="min-w-0"><x-panels.topbar :title="$title" /><main class="mx-auto min-h-[calc(100vh-4rem)] w-full max-w-screen-2xl px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-8">
        {{ $slot }}
    </main></div>
</div>
<nav aria-label="Student navigation" class="panel-mobile-nav fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white px-1 py-2 pb-[max(.5rem,env(safe-area-inset-bottom))] lg:hidden">
    <a href="{{ route('student.dashboard') }}" @if(request()->routeIs('student.dashboard')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('student.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Dashboard</a>
    <a href="{{ route('student.sessions.index') }}" @if(request()->routeIs('student.sessions.*', 'student.requests.*', 'student.reviews.*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('student.sessions.*', 'student.requests.*', 'student.reviews.*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Sessions</a>
    <a href="{{ route('student.payments.index') }}" @if(request()->routeIs('student.payments.*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('student.payments.*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Payments<x-pending-payment-dot :show="$hasPendingPayment" /></a>
    <a href="{{ route('student.mentors.index') }}" @if(request()->routeIs('student.mentors.*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('student.mentors.*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Mentors</a>
    <a href="{{ route('student.bookmarks.index') }}" @if(request()->routeIs('student.bookmarks.*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('student.bookmarks.*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Bookmarks</a>
    <a href="{{ route('student.profile') }}" @if(request()->routeIs('student.profile*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('student.profile*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Profile</a>
</nav>
<x-toast />
</body></html>
