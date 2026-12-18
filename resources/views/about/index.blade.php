@extends('layouts.public')
@section('title', 'About iDelta – Tutor Requests in Navi Mumbai')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-brand-900 to-brand-600 py-20 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl translate-x-1/3 -translate-y-1/3"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center relative">
        <div class="inline-flex items-center gap-2 bg-white/20 text-sm font-semibold px-4 py-2 rounded-full mb-6">
            About iDelta
        </div>
        <h1 data-motion-hero class="text-4xl sm:text-5xl font-extrabold mb-5 leading-tight">
            Empowering Learners<br>in Navi Mumbai
        </h1>
        <p class="text-brand-100 text-xl max-w-2xl mx-auto leading-relaxed">
            iDelta is preparing home tuition and doubt-help requests for students in Navi Mumbai while tutor onboarding and profile checks are underway.
        </p>
    </div>
</section>

{{-- Mission & Why iDelta Strip --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div data-motion-reveal class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Mission</span>
                <h2 data-motion-reveal class="text-3xl font-extrabold text-[#1B1836] mt-2 mb-5">
                    Making Reliable Tutoring Accessible to Every Student
                </h2>
                <p class="text-[#5F5B7A] leading-relaxed mb-5">
                    Tutor profiles are published only after our team checks identity and academic qualifications. Onboarding is underway before public profiles are listed.
                </p>
                <p class="text-[#5F5B7A] leading-relaxed mb-7">
                    Whether you are looking for home tuition in Kharghar, Vashi, Belapur, or Nerul, or sending a doubt request, fees are shown clearly before you send a request.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('tutors') }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors">
                        Find a Tutor
                    </a>
                    <a href="{{ route('become-tutor') }}" class="border-2 border-brand-600 text-brand-600 hover:bg-brand-50 font-semibold px-6 py-3 rounded-xl transition-colors">
                        Join as Tutor
                    </a>
                </div>
            </div>
            <div data-motion-reveal class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach([
                    ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label'=>'Verified Tutors', 'desc'=>'ID and qualifications are checked before profiles are listed'],
                    ['icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label'=>'Home Tuition Near You', 'desc'=>'Find tutors in your area of Navi Mumbai'],
                    ['icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z', 'label'=>'Doubt Help', 'desc'=>'Send your doubt and an approved tutor can reply with a session link'],
                    ['icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label'=>'Clear Fees', 'desc'=>'See the fee before you send a request'],
                ] as $item)
                <div class="bg-[#FAF8FF] rounded-2xl border border-[#E6E1F2] p-6 card-hover hover:border-brand-200 transition-all">
                    <div class="w-11 h-11 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    </div>
                    <div class="font-bold text-[#1B1836] mb-1">{{ $item['label'] }}</div>
                    <div class="text-xs text-[#5F5B7A]">{{ $item['desc'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-20 bg-[#FAF8FF]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-14">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">What We Stand For</span>
            <h2 data-motion-reveal class="text-3xl font-extrabold text-[#1B1836] mt-2">Our Core Values</h2>
        </div>
        <div data-motion-reveal class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['title'=>'Verification First', 'desc'=>'Tutors submit ID and academic documents for manual review by our team before listing.'],
                ['title'=>'Trust & Safety', 'desc'=>'Clear verification steps and transparent communication with students and parents.'],
                ['title'=>'Local Impact', 'desc'=>'Rooted in Navi Mumbai, connecting neighbourhood students and qualified educators.'],
                ['title'=>'Structured Doubt Help', 'desc'=>'Submit your doubt and receive a scheduled session link from an approved tutor.'],
                ['title'=>'Student-Centric', 'desc'=>'Focused on helping students build clear conceptual understanding at their own pace.'],
                ['title'=>'Clear Fees', 'desc'=>'Fees are displayed upfront before you submit a tuition or doubt request.'],
            ] as $val)
            <div class="bg-white rounded-2xl border border-[#E6E1F2] p-6 hover:border-brand-200 hover:shadow-lg hover:shadow-brand-50 transition-all card-hover">
                <div class="w-11 h-11 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-[#1B1836] mb-2">{{ $val['title'] }}</h3>
                <p class="text-sm text-[#5F5B7A] leading-relaxed">{{ $val['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
