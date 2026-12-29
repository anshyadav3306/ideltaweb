@extends('layouts.public')
@section('title', 'iDelta – Find the Right Tutor, Get Home Tuition & Solve Doubts | Navi Mumbai')

@section('content')

@php($approvedReviews = collect($approvedReviews ?? [])->where('status', 'approved')->values())

{{-- ============================================================
     HERO SECTION
     ============================================================ --}}
<section data-float-scene class="gradient-hero home-hero relative overflow-hidden pt-10 pb-12 sm:pt-16 sm:pb-20 lg:pt-24 lg:pb-28">
    {{-- Decorative background stays visible without JavaScript. --}}
    <div class="home-hero-mesh" aria-hidden="true"></div>
    <canvas data-hero-canvas class="home-hero-canvas" aria-hidden="true"></canvas>
    <svg class="home-hero-particles" viewBox="0 0 1200 500" preserveAspectRatio="none" aria-hidden="true">
        <g class="home-particle-lines">
            <path d="M0 175L440 300 820 30 1200 185 M120 0L610 390 1050 0 M0 360L420 420 910 100 1200 280 M250 0L780 100 1120 450 M70 500L540 240 1000 360 1200 310 M480 0L980 410"/>
        </g>
        <g class="home-particle-dots">
            @for($i = 0; $i < 90; $i++)
                <rect x="{{ ($i * 173 + 19) % 1200 }}" y="{{ ($i * 89 + 7) % 500 }}"
                    width="{{ $i % 5 === 0 ? 5 : 2.5 }}" height="{{ $i % 5 === 0 ? 5 : 2.5 }}"/>
            @endfor
        </g>
        <g transform="translate(555 165)">
            <path class="home-wire-shape" d="M0 0l28 -8 -8 27z M0 0l20 19 M28 -8L9 8 0 0 M9 8l11 11"/>
        </g>
        <g transform="translate(590 325)">
            <path class="home-wire-shape home-wire-shape-late" d="M0 4l14 -6 12 9 -4 16 -15 3 -9 -12z M0 4l12 8 14 -5 M12 12l10 11 M12 12L7 26 M14 -2l-2 14 -14 2"/>
        </g>
    </svg>
    {{-- Background decorative blobs --}}
    <div class="absolute top-0 right-0 w-96 h-96 bg-brand-200 rounded-full opacity-20 blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-brand-100 rounded-full opacity-30 blur-3xl translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">

            {{-- Left: Text --}}
            <div class="home-hero-copy">
                <div class="inline-flex items-center gap-2 bg-brand-100 text-brand-700 text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 rounded-full mb-5 sm:mb-6">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Your Complete Learning Partner
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-[3.3rem] font-extrabold leading-tight text-[#1B1836] mb-5 sm:mb-6">
                    Find the Right Tutor,<br class="hidden sm:block">
                    Get Home Tuition,<br class="hidden sm:block">
                    &amp; Solve <span class="text-brand-600">Your Doubts.</span>
                </h1>

                <p class="text-base sm:text-lg text-[#5F5B7A] mb-6 sm:mb-8 leading-relaxed max-w-lg">
                    Browse mentor profiles, check teaching details and fees, then request home tuition or online academic help in Navi Mumbai.
                </p>

                <div class="mb-6 max-w-xl">
                    <x-mentor-search />
                </div>

                <div class="flex flex-col min-[440px]:flex-row gap-3 sm:gap-4 mb-5">
                    <a href="{{ route('tutors') }}"
                       class="inline-flex w-full min-[440px]:w-auto justify-center items-center gap-2 border-2 border-brand-600 text-brand-700 hover:bg-brand-50 font-semibold px-6 py-3.5 rounded-xl transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Browse mentors
                    </a>
                    <a href="{{ route('request.create', ['type' => 'doubt']) }}"
                       class="inline-flex w-full min-[440px]:w-auto justify-center items-center gap-2 border-2 border-brand-600 text-brand-600 hover:bg-brand-50 font-semibold px-6 py-3.5 rounded-xl transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        Ask a Doubt
                    </a>
                </div>

                <p class="text-sm font-medium text-[#5F5B7A]">
                    Look for the green iDelta Verified badge to find mentors with approved identity and qualification documents.
                </p>
                <a href="{{ route('pricing') }}" class="mt-3 inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-4 py-2 text-sm font-bold text-brand-700 hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                    Zero platform fees <span aria-hidden="true">→</span> <span class="sr-only">View pricing details</span>
                </a>

                {{-- Compact service cards keep the hero visually balanced on phones. --}}
                <div class="home-mobile-cards mt-7 grid grid-cols-2 gap-3 lg:hidden" aria-label="iDelta services">
                    <div class="home-mobile-card flex min-h-20 items-center gap-3 rounded-2xl border border-[#E6E1F2] bg-white/90 p-3 shadow-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
                        </span>
                        <span class="text-sm font-bold leading-tight text-[#1B1836]">Home Tuition</span>
                    </div>
                    <div class="home-mobile-card home-mobile-card-delay flex min-h-20 items-center gap-3 rounded-2xl border border-[#E6E1F2] bg-white/90 p-3 shadow-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </span>
                        <span class="text-sm font-bold leading-tight text-[#1B1836]">Doubt Help</span>
                    </div>
                </div>
            </div>

            {{-- Right: Floating Cards --}}
            <div class="relative h-[480px] hidden lg:block">
                <div class="home-orbits" aria-hidden="true">
                    <span></span><span></span><span></span>
                </div>
                {{-- Center Image Placeholder --}}
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="home-orb flex h-36 w-36 items-center justify-center rounded-3xl bg-gradient-to-br from-[#7F46EA] to-[#5018B5] shadow-2xl shadow-brand-600/35">
                        <svg class="h-16 w-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                        </svg>
                    </div>
                </div>

                {{-- Floating card: Home Tuition --}}
                <div aria-hidden="true" class="home-float absolute top-8 left-0 bg-white rounded-2xl shadow-xl shadow-brand-100/60 border border-[#E6E1F2]">
                    <div class="w-9 h-9 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <p class="font-bold text-sm text-[#1B1836]">Home Tuition</p>
                    <p class="text-xs text-[#5F5B7A] mt-0.5">Learn in person</p>
                </div>

                {{-- Floating card: Doubt Help --}}
                <div aria-hidden="true" class="home-float home-float-delay absolute top-16 right-0 bg-white rounded-2xl shadow-xl shadow-brand-100/60 border border-[#E6E1F2]">
                    <div class="w-9 h-9 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <p class="font-bold text-sm text-[#1B1836]">Doubt Help</p>
                    <p class="text-xs text-[#5F5B7A] mt-0.5">Send a doubt request</p>
                </div>

                {{-- Floating card: All Classes --}}
                <div aria-hidden="true" class="home-float home-float-slow absolute bottom-24 left-4 bg-white rounded-2xl shadow-xl shadow-brand-100/60 border border-[#E6E1F2]">
                    <div class="w-9 h-9 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <p class="font-bold text-sm text-[#1B1836]">All Classes</p>
                    <p class="text-xs text-[#5F5B7A] mt-0.5">Class 1 – 12 &amp; College</p>
                </div>

                {{-- Floating card: Clear Fees --}}
                <div aria-hidden="true" class="home-float home-float-last absolute bottom-16 right-4 bg-white rounded-2xl shadow-xl shadow-brand-100/60 border border-[#E6E1F2]">
                    <div class="w-9 h-9 bg-brand-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="font-bold text-sm text-[#1B1836]">Clear Fees</p>
                    <p class="text-xs text-[#5F5B7A] mt-0.5">See fees before requesting</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     WHY IDELTA STRIP (4 honest benefits, purple & white)
     ============================================================ --}}
<section class="py-10 bg-white border-b border-[#E6E1F2]" aria-label="Why iDelta">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div data-motion-reveal class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label'=>'iDelta Verified', 'desc'=>'Badge shown after identity and qualification documents are approved'],
                ['icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label'=>'Home Tuition Near You', 'desc'=>'Find tutors in your area of Navi Mumbai'],
                ['icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z', 'label'=>'Doubt Help', 'desc'=>'Send your doubt and an approved tutor can reply with a session link'],
                ['icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label'=>'Clear Fees', 'desc'=>'See the fee before you send a request'],
            ] as $item)
            <div class="flex items-start gap-4 p-5 rounded-2xl bg-[#FAF8FF] border border-[#E6E1F2]">
                <div class="w-12 h-12 shrink-0 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-sm text-[#1B1836]">{{ $item['label'] }}</div>
                    <div class="text-xs text-[#5F5B7A] mt-0.5">{{ $item['desc'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     HOW IDELTA WORKS
     ============================================================ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div data-motion-reveal class="text-center mb-14">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Simple Process</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1B1836] mt-2">How iDelta Works</h2>
            <p class="text-[#5F5B7A] mt-3 max-w-xl mx-auto">Browse mentors, check their details and fees, then send a request through iDelta.</p>
        </div>

        <div data-motion-reveal class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative">
            @foreach([
                ['step'=>'01', 'icon'=>'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'title'=>'Browse', 'desc'=>'Explore mentor profiles by subject, class, teaching mode, and local area.'],
                ['step'=>'02', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title'=>'Choose', 'desc'=>'Review teaching details, fees, and the iDelta Verified badge, then send a request.'],
                ['step'=>'03', 'icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title'=>'Confirm', 'desc'=>'Once the mentor accepts, confirm the schedule and pay securely through iDelta when a fee applies.'],
                ['step'=>'04', 'icon'=>'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'title'=>'Learn', 'desc'=>'Join online or attend home tuition, then confirm the session in your account.'],
            ] as $i => $step)
            <div class="relative text-center">
                {{-- Arrow between steps (not last) --}}
                @if($i < 3)
                <div class="hidden lg:block absolute top-6 left-[60%] right-0 h-0.5 bg-gradient-to-r from-brand-200 to-brand-100 z-0"></div>
                @endif

                <div class="relative z-10">
                    <div class="w-14 h-14 bg-brand-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-brand-200">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="text-xs font-bold text-brand-600 tracking-widest uppercase mb-1">Step {{ $step['step'] }}</div>
                    <h3 class="text-xl font-bold text-[#1B1836] mb-2">{{ $step['title'] }}</h3>
                    <p class="text-sm text-[#5F5B7A] leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     SUBJECT CATEGORIES
     ============================================================ --}}
<section class="py-20 bg-[#FAF8FF]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div data-motion-reveal class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Explore</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1B1836] mt-2">Popular Subjects</h2>
            </div>
            <a href="{{ route('subjects') }}" class="text-brand-600 font-semibold hover:text-brand-700 text-sm flex items-center gap-1">
                View all subjects
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div data-motion-reveal class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach([
                ['name'=>'Mathematics',      'icon'=>'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['name'=>'Science',          'icon'=>'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                ['name'=>'English',          'icon'=>'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129'],
                ['name'=>'Physics',          'icon'=>'M13 10V3L4 14h7v7l9-11h-7z'],
                ['name'=>'Chemistry',        'icon'=>'atom'],
                ['name'=>'Biology',          'icon'=>'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['name'=>'Computer Science', 'icon'=>'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['name'=>'History',          'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['name'=>'Economics',        'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['name'=>'Accountancy',      'icon'=>'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ] as $subj)
            <a href="{{ route('tutors') }}"
               class="group flex flex-col items-center text-center p-6 bg-white rounded-2xl border border-[#E6E1F2] hover:border-brand-200 hover:shadow-lg hover:shadow-brand-100/50 transition-all duration-200">
                <div class="w-14 h-14 bg-[#EDE5FF] rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-7 h-7 text-[#6425D9]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        @if($subj['icon'] === 'atom')
                            <circle cx="12" cy="12" r="1.5"/><ellipse cx="12" cy="12" rx="9" ry="4" transform="rotate(30 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="4" transform="rotate(-30 12 12)"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $subj['icon'] }}"/>
                        @endif
                    </svg>
                </div>
                <div class="font-semibold text-sm text-[#1B1836] group-hover:text-brand-600 transition-colors">{{ $subj['name'] }}</div>
                <div class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-brand-700">View tutors <span aria-hidden="true">→</span></div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     WHY IDELTA
     ============================================================ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-14">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Why Choose Us</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1B1836] mt-2">Why iDelta?</h2>
            <p class="text-[#5F5B7A] mt-3 max-w-xl mx-auto">Find mentors for home tuition and online academic help across Navi Mumbai.</p>
        </div>

        <div data-motion-reveal class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title'=>'Mentor Review', 'desc'=>'Profiles are reviewed before listing. Approved identity and qualification documents earn the iDelta Verified badge.', 'points'=>['Look for the iDelta Verified badge','Find mentors by subject and area','See fees before requesting']],
                ['icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z', 'title'=>'Doubt Help', 'desc'=>'Send a doubt request. An approved tutor can respond with a session link.', 'points'=>['Share text or question photo','Receive a session link if a tutor accepts','See the fee before confirming']],
                ['icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title'=>'Ways to Learn', 'desc'=>'Choose in-person home tuition or online sessions with mentors across Navi Mumbai.', 'points'=>['CBSE, ICSE &amp; State Board','Class 1–12, college &amp; exams','Learn at home or online']],
            ] as $why)
            <div class="p-8 rounded-2xl border border-[#E6E1F2] hover:border-brand-100 hover:shadow-xl hover:shadow-brand-50/80 transition-all duration-200 card-hover">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 bg-[#EDE5FF] text-[#6425D9]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $why['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#1B1836] mb-3">{!! $why['title'] !!}</h3>
                <p class="text-[#5F5B7A] text-sm leading-relaxed mb-5">{{ $why['desc'] }}</p>
                <ul class="space-y-2">
                    @foreach($why['points'] as $pt)
                    <li class="flex items-center gap-2 text-sm text-[#1B1836]">
                        <svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {!! $pt !!}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     TESTIMONIALS — hidden unless real approved reviews exist
     ============================================================ --}}
@if(!empty($approvedReviews) && count($approvedReviews) >= config('idelta.min_counts.reviews', 5))
<section class="py-20 bg-[#FAF8FF]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-14">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Student Reviews</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1B1836] mt-2">What Students Say</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($approvedReviews as $review)
            <div class="bg-white rounded-2xl p-7 shadow-sm border border-[#E6E1F2] card-hover">
                <div class="flex gap-1 mb-4">
                    @for($i = 0; $i < $review->rating_overall; $i++)
                    <svg class="w-5 h-5 text-[#F5B301]" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <p class="text-[#1B1836] text-sm leading-relaxed mb-5 italic">"{{ $review->comment }}"</p>
                <div class="flex items-center gap-3 pt-4 border-t border-[#E6E1F2]">
                    <div class="font-bold text-sm text-[#1B1836]">{{ $review->student->name }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     CTA BANNER
     ============================================================ --}}
<section class="py-20 gradient-brand relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center relative">
        <div class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-semibold px-4 py-2 rounded-full mb-6">
            Navi Mumbai Tutoring &amp; Doubt Help
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-5 leading-tight">
            Ready to Get<br>Started?
        </h2>
        <p class="text-brand-100 text-lg mb-10 max-w-xl mx-auto leading-relaxed">
            Browse mentor profiles, compare their teaching details and fees, and send a request through iDelta.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('tutors') }}"
               class="inline-flex items-center gap-2 bg-white text-brand-600 hover:bg-brand-50 font-bold px-8 py-4 rounded-xl transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Find a Tutor Near Me
            </a>
            <a href="{{ route('request.create', ['type' => 'doubt']) }}"
               class="inline-flex items-center gap-2 border-2 border-white text-white hover:bg-white/10 font-bold px-8 py-4 rounded-xl transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Ask a Doubt
            </a>
        </div>
    </div>
</section>

@endsection
