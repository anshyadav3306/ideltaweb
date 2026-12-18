@extends('layouts.public')
@section('title', 'Find Tutors Near You – iDelta Navi Mumbai')

@section('content')

@php($tutors = collect($tutors ?? [])->where('verification_status', 'approved')->values())

{{-- Breadcrumb --}}
<div class="bg-[#FAF8FF] border-b border-[#E6E1F2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3">
        <nav class="flex items-center gap-2 text-sm text-[#5F5B7A]">
            <a href="{{ route('home') }}" class="hover:text-brand-600 transition-colors">Home</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-[#1B1836] font-medium">Find Tutors</span>
        </nav>
    </div>
</div>

{{-- Page Header --}}
<div class="bg-gradient-to-r from-brand-700 to-brand-500 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center text-white">
        <h1 data-motion-hero class="text-3xl sm:text-4xl font-extrabold mb-3">Tutor Profiles Are Being Verified</h1>
        <p class="text-brand-100 text-lg max-w-xl mx-auto">Tutor onboarding is underway in Navi Mumbai. Public profiles will appear after identity and qualification checks.</p>

        {{-- Search Bar --}}
        <div class="mt-8 max-w-3xl mx-auto bg-white rounded-2xl shadow-xl p-2 flex flex-col lg:flex-row gap-2">
            <select class="flex-1 px-4 py-3 rounded-xl text-[#1B1836] text-sm border border-[#E6E1F2] focus:outline-none focus:border-brand-400 bg-white">
                <option>Select Location</option>
                <option>Kharghar</option>
                <option>Belapur</option>
                <option>Vashi</option>
                <option>Nerul</option>
                <option>Panvel</option>
                <option>Airoli</option>
                <option>Ghansoli</option>
                <option>Kopar Khairane</option>
            </select>
            <select class="flex-1 px-4 py-3 rounded-xl text-[#1B1836] text-sm border border-[#E6E1F2] focus:outline-none focus:border-brand-400 bg-white">
                <option>Select Class</option>
                @foreach(range(1,12) as $c)
                <option>Class {{ $c }}</option>
                @endforeach
                <option>College / Undergraduate</option>
            </select>
            <select class="flex-1 px-4 py-3 rounded-xl text-[#1B1836] text-sm border border-[#E6E1F2] focus:outline-none focus:border-brand-400 bg-white">
                <option>Select Subject</option>
                @foreach(['Mathematics','Science','English','Physics','Chemistry','Biology','Computer Science','History','Economics','Accountancy'] as $s)
                <option>{{ $s }}</option>
                @endforeach
            </select>
            <a href="{{ route('contact') }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-7 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Request Tutor
            </a>
        </div>
    </div>
</div>

{{-- Main Layout --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- SIDEBAR FILTERS --}}
        <aside class="w-full lg:w-64 shrink-0">
            <div class="bg-white rounded-2xl border border-[#E6E1F2] p-6 sticky top-20">
                <div class="flex items-center justify-between mb-5">
                    <h2 data-motion-reveal class="font-bold text-[#1B1836]">Filters</h2>
                </div>

                <div class="mb-6">
                    <h3 class="font-semibold text-sm text-[#1B1836] mb-3">Teaching Mode</h3>
                    <div class="space-y-2">
                        @foreach(['Home', 'Online'] as $mode)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" class="w-4 h-4 rounded text-brand-600 border-gray-300 focus:ring-brand-500">
                            <span class="text-sm text-[#5F5B7A] group-hover:text-[#1B1836] transition-colors">{{ $mode }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="mb-6 pt-5 border-t border-[#E6E1F2]">
                    <h3 class="font-semibold text-sm text-[#1B1836] mb-3">Board</h3>
                    <div class="space-y-2">
                        @foreach(['CBSE', 'ICSE', 'Maharashtra State Board', 'IB', 'IGCSE'] as $board)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" class="w-4 h-4 rounded text-brand-600 border-gray-300 focus:ring-brand-500">
                            <span class="text-sm text-[#5F5B7A] group-hover:text-[#1B1836] transition-colors">{{ $board }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="block text-center w-full mt-4 bg-brand-600 hover:bg-brand-700 text-white font-semibold py-3 rounded-xl transition-colors text-sm">
                    Request a Tutor
                </a>
            </div>
        </aside>

        {{-- TUTOR DIRECTORY (live DB only, otherwise onboarding state) --}}
        <div class="flex-1">
            <div class="mb-6">
                <h2 data-motion-reveal class="font-bold text-[#1B1836]">
                    Tutor Profiles in Navi Mumbai
                    @if(isset($tutors) && count($tutors) >= config('idelta.min_counts.tutors', 10))
                    <span class="text-[#5F5B7A] font-normal">({{ count($tutors) }})</span>
                    @endif
                </h2>
                <p class="text-sm text-[#5F5B7A] mt-0.5">ID and qualifications checked by our team</p>
            </div>

            @if(isset($tutors) && count($tutors) > 0)
            <div data-motion-reveal class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($tutors as $tutor)
                <div class="bg-white rounded-2xl border border-[#E6E1F2] p-5 card-hover">
                    <div class="font-bold text-sm text-[#1B1836]">{{ $tutor->user->name }}</div>
                    <a href="{{ route('request.create', ['type' => 'general', 'tutor' => $tutor->slug]) }}" class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Request this mentor</a>
                    @if($tutor->fee_home_monthly)
                    <div class="text-lg font-extrabold text-[#1B1836] mt-3">₹{{ number_format($tutor->fee_home_monthly) }} <span class="text-xs font-normal text-[#5F5B7A]">/month</span></div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-[#FAF8FF] rounded-2xl border border-[#E6E1F2] p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-[#1B1836] mb-2">Tutor Profiles Are Being Verified</h3>
                <p class="text-sm text-[#5F5B7A] max-w-md mx-auto mb-6">
                    We are onboarding and verifying tutors across Navi Mumbai before public listings go live. Submit a request or apply as a tutor below.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('contact') }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm">Request a Tutor</a>
                    <a href="{{ route('become-tutor') }}" class="border-2 border-brand-600 text-brand-600 hover:bg-white font-semibold px-6 py-2.5 rounded-xl text-sm">Apply as a Tutor</a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
