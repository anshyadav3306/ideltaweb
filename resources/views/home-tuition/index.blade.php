@extends('layouts.public')
@section('title', 'Home Tuition Requests in Navi Mumbai | iDelta')

@section('content')

@php($tutors = collect($tutors ?? [])->where('verification_status', 'approved')->values())

{{-- Hero --}}
<section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-500 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl translate-x-1/2 -translate-y-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
        <div class="text-center text-white mb-10">
            <div class="inline-flex items-center gap-2 bg-white/20 text-sm font-semibold px-4 py-2 rounded-full mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Home Tuition in Navi Mumbai
            </div>
            <h1 data-motion-hero class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-4 leading-tight">
                Request Home Tuition<br>Near You in Navi Mumbai
            </h1>
            <p class="text-brand-100 text-lg max-w-xl mx-auto">Personalised one-on-one learning at home across Navi Mumbai.</p>
        </div>

        {{-- Search --}}
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-2xl p-2 flex flex-col sm:flex-row gap-2">
            <select class="flex-1 px-4 py-3 rounded-xl text-[#1B1836] text-sm border border-[#E6E1F2] focus:outline-none focus:border-brand-400">
                <option>Your Area in Navi Mumbai</option>
                @foreach(['Kharghar','Belapur','Vashi','Nerul','Panvel','Airoli','Ghansoli','Kopar Khairane','Sanpada','Turbhe'] as $loc)
                <option>{{ $loc }}</option>
                @endforeach
            </select>
            <select class="flex-1 px-4 py-3 rounded-xl text-[#1B1836] text-sm border border-[#E6E1F2] focus:outline-none focus:border-brand-400">
                <option>Select Class</option>
                @foreach(range(1,12) as $c)<option>Class {{ $c }}</option>@endforeach
                <option>College</option>
            </select>
            <select class="flex-1 px-4 py-3 rounded-xl text-[#1B1836] text-sm border border-[#E6E1F2] focus:outline-none focus:border-brand-400">
                <option>Select Subject</option>
                @foreach(['Mathematics','Science','English','Physics','Chemistry','Biology','Computer Science','History','Economics','Accountancy'] as $s)
                <option>{{ $s }}</option>
                @endforeach
            </select>
            <a href="{{ route('request.create', ['type' => 'home_tuition']) }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Request Tutor
            </a>
        </div>
    </div>
</section>

{{-- Why iDelta Badges (purple & white) --}}
<div class="bg-white border-b border-[#E6E1F2] py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div data-motion-reveal class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                    ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label'=>'Tutor Checks', 'sub'=>'ID and qualifications checked before listing'],
                ['icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label'=>'Home Tuition Near You', 'sub'=>'Find tutors in your area of Navi Mumbai'],
                ['icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z', 'label'=>'Doubt Help', 'sub'=>'Send your doubt and a tutor replies with a session link'],
                ['icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label'=>'Clear Fees', 'sub'=>'See the fee before you send a request'],
            ] as $trust)
            <div class="flex items-start gap-3 p-4 rounded-xl bg-[#FAF8FF] border border-[#E6E1F2]">
                <div class="w-10 h-10 shrink-0 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $trust['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-sm text-[#1B1836]">{{ $trust['label'] }}</div>
                    <div class="text-xs text-[#5F5B7A] mt-0.5">{{ $trust['sub'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Main Layout --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Sidebar --}}
        <aside class="w-full lg:w-64 shrink-0">
            <div class="bg-white rounded-2xl border border-[#E6E1F2] p-6 sticky top-20">
                <div class="flex items-center justify-between mb-5">
                    <h2 data-motion-reveal class="font-bold text-[#1B1836]">Filter Tutors</h2>
                </div>

                <div class="space-y-5">
                    <div>
                        <h3 class="font-semibold text-sm text-[#1B1836] mb-2">Area</h3>
                        <div class="space-y-2">
                            @foreach(['Kharghar','Belapur','Vashi','Nerul','Panvel','Airoli'] as $area)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded text-brand-600 border-gray-300">
                                <span class="text-sm text-[#5F5B7A] group-hover:text-[#1B1836]">{{ $area }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#E6E1F2]">
                        <h3 class="font-semibold text-sm text-[#1B1836] mb-2">Board</h3>
                        <div class="space-y-2">
                            @foreach(['CBSE','ICSE','Maharashtra State Board'] as $brd)
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 rounded text-brand-600 border-gray-300">
                                <span class="text-sm text-[#5F5B7A]">{{ $brd }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('request.create', ['type' => 'home_tuition']) }}" class="block text-center w-full mt-5 bg-brand-600 hover:bg-brand-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors">
                    Request Home Tutor
                </a>
            </div>
        </aside>

        {{-- Tutor List (live DB only, otherwise onboarding message) --}}
        <div class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 data-motion-reveal class="font-bold text-[#1B1836]">
                        Home Tutors in Navi Mumbai
                        @if(isset($tutors) && count($tutors) >= config('idelta.min_counts.tutors', 10))
                        <span class="font-normal text-[#5F5B7A]">({{ count($tutors) }})</span>
                        @endif
                    </h2>
                    <p class="text-sm text-[#5F5B7A] mt-0.5">Tutor profiles are checked for ID and qualifications before listing</p>
                </div>
            </div>

            @if(isset($tutors) && count($tutors) > 0)
            <div data-motion-reveal class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($tutors as $tutor)
                <div class="bg-white rounded-2xl border border-[#E6E1F2] p-5 card-hover">
                    <div class="font-bold text-sm text-[#1B1836]">{{ $tutor->user->name }}</div>
                    @if($tutor->fee_home_monthly)
                    <div class="text-lg font-extrabold text-[#1B1836] mt-3">₹{{ number_format($tutor->fee_home_monthly) }} <span class="text-xs font-normal text-[#5F5B7A]">/month</span></div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-white rounded-2xl border border-[#E6E1F2] p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <h3 class="text-lg font-bold text-[#1B1836] mb-2">Home Tutors Onboarding Soon</h3>
                <p class="text-sm text-[#5F5B7A] max-w-md mx-auto mb-6">
                    We are onboarding and verifying tutors across Navi Mumbai. Send your home tuition request and our team will respond during Mon–Sat, 9 AM – 8 PM.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('request.create', ['type' => 'home_tuition']) }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm">Request a Home Tutor</a>
                    <a href="{{ route('become-tutor') }}" class="border-2 border-brand-600 text-brand-600 hover:bg-brand-50 font-semibold px-6 py-2.5 rounded-xl text-sm">Apply as a Tutor</a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
