@extends('layouts.public')
@section('title', 'Doubt Help Requests in Navi Mumbai | iDelta')

@section('content')

@php($experts = collect($experts ?? [])->where('verification_status', 'approved')->values())

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-brand-800 to-brand-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center text-white">
        <div class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-semibold px-4 py-2 rounded-full mb-4">
            Doubt Help
        </div>
        <h1 data-motion-hero class="text-3xl sm:text-4xl font-extrabold mb-3">Send a Doubt-Help Request</h1>
        <p class="text-brand-100 max-w-xl mx-auto mb-8">Tutor onboarding and profile checks are underway. Submit your doubt request and our team will follow up during Mon–Sat, 9 AM–8 PM.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- LEFT: FILTER PANEL --}}
        <aside class="w-full lg:w-64 shrink-0">
            <div class="bg-white rounded-2xl border border-[#E6E1F2] p-6 sticky top-20">
                <h2 data-motion-reveal class="font-bold text-[#1B1836] mb-5 flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Doubt Filter
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-semibold text-[#5F5B7A] uppercase tracking-wider mb-1.5 block">Subject</label>
                        <select class="w-full px-3 py-2.5 text-sm border border-[#E6E1F2] rounded-xl focus:outline-none focus:border-brand-400 text-[#1B1836]">
                            <option>All Subjects</option>
                            @foreach(['Mathematics','Physics','Chemistry','Biology','Computer Science','English','Economics','Accountancy'] as $s)
                            <option>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-[#5F5B7A] uppercase tracking-wider mb-1.5 block">Class / Level</label>
                        <select class="w-full px-3 py-2.5 text-sm border border-[#E6E1F2] rounded-xl focus:outline-none focus:border-brand-400 text-[#1B1836]">
                            <option>All Levels</option>
                            @foreach(range(6,12) as $c)<option>Class {{ $c }}</option>@endforeach
                            <option>College / UG</option>
                            <option>Competitive Exams</option>
                        </select>
                    </div>
                </div>

                <a href="{{ route('request.create', ['type' => 'doubt']) }}" class="block text-center w-full mt-5 bg-brand-600 hover:bg-brand-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors">
                    Submit Doubt Request
                </a>
            </div>
        </aside>

        {{-- CENTER: EXPERTS LIST (live DB only, otherwise onboarding message) --}}
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <h2 data-motion-reveal class="font-bold text-[#1B1836] text-lg">
                    Subject Tutors for Doubt Help
                    @if(isset($experts) && count($experts) >= config('idelta.min_counts.tutors', 10))
                    <span class="text-sm font-normal text-[#5F5B7A]">({{ count($experts) }})</span>
                    @endif
                </h2>
            </div>

            @if(isset($experts) && count($experts) > 0)
            <div class="space-y-4">
                @foreach($experts as $expert)
                <div class="bg-white rounded-2xl border border-[#E6E1F2] p-5 card-hover flex flex-col sm:flex-row gap-5 items-start">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-[#1B1836]">{{ $expert->user->name }}</h3>
                        <p class="text-xs text-[#5F5B7A] mt-1">{{ $expert->headline }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-white rounded-2xl border border-[#E6E1F2] p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-[#1B1836] mb-2">Doubt-Help Tutors Are Onboarding</h3>
                <p class="text-sm text-[#5F5B7A] max-w-md mx-auto mb-6">
                    Tutor onboarding is underway. You can submit a doubt request, and support is available Mon–Sat, 9 AM – 8 PM.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('request.create', ['type' => 'doubt']) }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm">Send Your Doubt</a>
                    <a href="{{ route('become-tutor') }}" class="border-2 border-brand-600 text-brand-600 hover:bg-brand-50 font-semibold px-6 py-2.5 rounded-xl text-sm">Apply as a Tutor</a>
                </div>
            </div>
            @endif
        </div>

        {{-- RIGHT PANEL --}}
        <div class="w-full lg:w-72 shrink-0">
            <div class="bg-gradient-to-br from-brand-600 to-brand-800 rounded-2xl p-6 text-white sticky top-20">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Have a Doubt?</h3>
                <p class="text-brand-100 text-sm mb-5">Submit your doubt request. Our team will follow up during support hours while tutor onboarding continues.</p>
                <ul class="space-y-3 mb-6">
                    @foreach(['Tutor checks before public profiles', 'Fee details shared before a session is confirmed', 'Support Mon–Sat, 9 AM – 8 PM'] as $feat)
                    <li class="flex items-center gap-2 text-sm text-brand-100">
                        <svg class="w-4 h-4 text-white shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        {{ $feat }}
                    </li>
                    @endforeach
                </ul>
                <a href="{{ route('request.create', ['type' => 'doubt']) }}" class="block text-center w-full bg-white text-brand-700 hover:bg-brand-50 font-bold py-3 rounded-xl transition-colors text-sm">
                    Send Doubt Request
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
