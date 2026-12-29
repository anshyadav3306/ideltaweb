@props(['title' => 'Mentor dashboard'])
@php
    $mentorProfileId = auth()->user()->tutorProfile?->id;
    $hasPendingPayment = $mentorProfileId && \App\Models\Payment::query()
        ->where('tutor_profile_id', $mentorProfileId)
        ->whereIn('status', ['created', 'authorized'])
        ->exists();
    $hasPendingRequest = $mentorProfileId && auth()->user()->tutorProfile->enquiries()
        ->whereIn('status', ['new', 'awaiting_tutor'])
        ->where(fn ($active) => $active->whereNull('expires_at')->orWhere('expires_at', '>', now()))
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
        <a href="{{ route('tutor.dashboard') }}" class="mb-8 flex items-center gap-3 px-3 text-xl font-extrabold text-[#2A0F63]">iDelta <span class="rounded-full bg-brand-100 px-2 py-1 text-xs font-semibold text-brand-800">Mentor</span></a>
        <nav aria-label="Mentor navigation" class="space-y-1">
            <a href="{{ route('tutor.dashboard') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('tutor.dashboard') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Dashboard</a>
            <a href="{{ route('tutor.requests.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('tutor.requests.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Requests<x-pending-payment-dot :show="$hasPendingRequest" label="New student request" /></a>
            <a href="{{ route('tutor.sessions') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('tutor.sessions') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Sessions</a>
            <a href="{{ route('tutor.payments.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('tutor.payments.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Payments<x-pending-payment-dot :show="$hasPendingPayment" /></a>
            <a href="{{ route('tutor.profile') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('tutor.profile') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Profile</a>
            <a href="{{ route('tutor.account') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('tutor.account*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Account settings</a>
            <a href="{{ route('notifications.index') }}" @class(['flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold', request()->routeIs('notifications.*') ? 'bg-brand-600 text-white' : 'text-ink hover:bg-brand-100'])>Notifications</a>
        </nav>
        <p class="mt-auto px-3 text-xs text-muted">iDelta · Navi Mumbai</p>
    </aside>
    <div class="min-w-0"><x-panels.topbar :title="$title" /><main class="mx-auto min-h-[calc(100vh-4rem)] w-full max-w-screen-2xl px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-8">{{ $slot }}</main></div>
</div>
<nav aria-label="Mentor navigation" class="panel-mobile-nav fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white px-1 py-2 pb-[max(.5rem,env(safe-area-inset-bottom))] lg:hidden">
    <a href="{{ route('tutor.dashboard') }}" @if(request()->routeIs('tutor.dashboard')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('tutor.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Dashboard</a>
    <a href="{{ route('tutor.requests.index') }}" @if(request()->routeIs('tutor.requests.*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('tutor.requests.*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Requests<x-pending-payment-dot :show="$hasPendingRequest" label="New student request" /></a>
    <a href="{{ route('tutor.sessions') }}" @if(request()->routeIs('tutor.sessions')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('tutor.sessions') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Sessions</a>
    <a href="{{ route('tutor.payments.index') }}" @if(request()->routeIs('tutor.payments.*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('tutor.payments.*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Payments<x-pending-payment-dot :show="$hasPendingPayment" /></a>
    <a href="{{ route('tutor.profile') }}" @if(request()->routeIs('tutor.profile')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('tutor.profile') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Profile</a>
    <a href="{{ route('tutor.account') }}" @if(request()->routeIs('tutor.account*')) aria-current="page" @endif @class(['flex min-h-11 min-w-0 items-center justify-center rounded-xl px-1 text-center font-semibold', request()->routeIs('tutor.account*') ? 'bg-brand-50 text-brand-700' : 'text-muted'])>Settings</a>
</nav>
<x-toast />
</body></html>
