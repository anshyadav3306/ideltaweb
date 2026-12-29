@extends('layouts.public')
@section('title', 'Pricing – Clear Fees Before You Request | iDelta')

@section('content')

<div class="bg-[#FAF8FF] py-16" x-data="{ tab: 'students' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Header --}}
        <div class="text-center mb-10">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Clear Fees</span>
            <h1 data-motion-hero class="text-3xl sm:text-4xl font-extrabold text-[#1B1836] mt-2 mb-3">Transparent Fees, Before You Request</h1>
            <p class="text-[#5F5B7A] max-w-xl mx-auto">See the fee clearly before sending a home tuition or doubt-solving request.</p>
        </div>

        <section aria-labelledby="platform-fees-heading" class="mx-auto mb-10 max-w-4xl rounded-2xl border border-brand-200 bg-white p-5 shadow-sm sm:p-7">
            <p class="text-xs font-bold uppercase tracking-wider text-brand-700">iDelta platform fees</p>
            <h2 id="platform-fees-heading" class="mt-1 text-2xl font-extrabold text-ink sm:text-3xl">Zero platform fees</h2>
            <p class="mt-2 text-sm leading-6 text-muted">Mentors set their tuition fees. iDelta currently charges no platform fee.</p>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-brand-50 p-4">
                    <h3 class="font-bold text-ink">Direct payment</h3>
                    <p class="mt-1 text-sm leading-6 text-muted">Students and mentors may arrange payment directly at their own risk. Agree on the fee and terms beforehand.</p>
                </div>
                <div class="rounded-xl border border-line p-4">
                    <h3 class="font-bold text-ink">Payment via iDelta <span class="ml-1 text-xs font-semibold text-brand-700">Recommended</span></h3>
                    <p class="mt-1 text-sm leading-6 text-muted">Platform payment is planned and is not available yet. Check here for updates before paying.</p>
                </div>
            </div>
        </section>

        {{-- Toggle --}}
        <div class="flex justify-center mb-12">
            <div class="flex bg-white border border-[#E6E1F2] p-1.5 rounded-2xl shadow-sm">
                <button type="button" @click="tab='students'" :class="tab==='students' ? 'bg-brand-600 text-white shadow' : 'text-[#5F5B7A] hover:text-brand-600'"
                        class="px-6 py-2.5 rounded-xl font-semibold text-sm transition-all">
                    For Students
                </button>
                <button type="button" @click="tab='tutors'" :class="tab==='tutors' ? 'bg-brand-600 text-white shadow' : 'text-[#5F5B7A] hover:text-brand-600'"
                        class="px-6 py-2.5 rounded-xl font-semibold text-sm transition-all">
                    For Tutors
                </button>
            </div>
        </div>

        {{-- For Students --}}
        <div x-show="tab==='students'" x-transition:enter="motion-transition" x-transition:enter-start="motion-from" x-transition:enter-end="motion-to" x-transition:leave="motion-transition" x-transition:leave-start="motion-to" x-transition:leave-end="motion-from">
            <div data-motion-reveal class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl border border-[#E6E1F2] p-7 card-hover">
                    <h2 data-motion-reveal class="text-xl font-extrabold text-[#1B1836] mb-2">Home Tuition</h2>
                <p class="text-sm text-[#5F5B7A] mb-6">Fees are shown on tutor profiles when available. Check the displayed fee before sending a request.</p>
                    <ul class="space-y-3 mb-7 text-sm text-[#1B1836]">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Free to browse &amp; send enquiries</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Clear fee shown before request</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> ID &amp; qualification checked tutors</li>
                    </ul>
                    <a href="{{ route('home-tuition') }}" class="block w-full text-center border-2 border-brand-600 text-brand-600 hover:bg-brand-50 font-bold py-3 rounded-xl transition-all">Request Home Tuition</a>
                </div>

                <div class="bg-gradient-to-b from-brand-700 to-brand-900 rounded-2xl p-7 text-white card-hover">
                    <h2 data-motion-reveal class="text-xl font-extrabold mb-2">Doubt-Help Sessions</h2>
                <p class="text-sm text-brand-200 mb-6">Send a doubt request. If an approved tutor accepts, they will share the session details and fee before you confirm.</p>
                    <ul class="space-y-3 mb-7 text-sm">
                <li class="flex items-center gap-2"><svg class="w-4 h-4 text-white shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> No payment is collected on iDelta</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-white shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Zero platform fees</li>
                    </ul>
                    <a href="{{ route('live-doubts') }}" class="block w-full text-center bg-white text-brand-700 hover:bg-brand-50 font-bold py-3 rounded-xl transition-all">Ask a Doubt</a>
                </div>
            </div>
        </div>

        {{-- For Tutors --}}
        <div x-show="tab==='tutors'" x-cloak x-transition:enter="motion-transition" x-transition:enter-start="motion-from" x-transition:enter-end="motion-to" x-transition:leave="motion-transition" x-transition:leave-start="motion-to" x-transition:leave-end="motion-from">
            <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-[#E6E1F2] p-8 card-hover">
                <h2 data-motion-reveal class="text-xl font-extrabold text-[#1B1836] mb-2">Mentor profiles</h2>
                <p class="text-sm text-[#5F5B7A] mb-6">Applying and creating a mentor profile is free. Approved identity and qualification documents earn the iDelta Verified badge. Mentors choose their fees for home tuition and doubt sessions.</p>
                <ul class="space-y-3 mb-7 text-sm text-[#1B1836]">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Free application &amp; verification review</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Set your own subject and session rates</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Clear terms shared during onboarding</li>
                </ul>
                <a href="{{ route('become-tutor') }}" class="block w-full text-center bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl transition-all">Apply as a Tutor</a>
            </div>
        </div>

        {{-- Trust Row --}}
        <div data-motion-reveal class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 max-w-4xl mx-auto text-center">
            @foreach([
                ['label'=>'iDelta Verified', 'sub'=>'Badge after document approval'],
                ['label'=>'Clear Fees', 'sub'=>'See fee before requesting'],
                                ['label'=>'Local Focus', 'sub'=>'Across Navi Mumbai'],
            ] as $trust)
            <div class="p-4">
                <div class="font-bold text-sm text-[#1B1836]">{{ $trust['label'] }}</div>
                <div class="text-xs text-[#5F5B7A] mt-1">{{ $trust['sub'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- FAQ --}}
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <h2 data-motion-reveal class="text-2xl font-extrabold text-[#1B1836] text-center mb-10">Frequently Asked Questions</h2>
        <div class="space-y-3">
            @foreach([
                ['q'=>'How do I see the fee before booking?', 'a'=>'When a tutor profile or response includes a fee, review it before confirming your request.'],
                ['q'=>'How do doubt-help sessions work?', 'a'=>'Send your doubt with your subject and class. If an approved tutor accepts, they can share the fee and an online session link.'],
                ['q'=>'Is there a fee to browse or apply as a tutor?', 'a'=>'No. Browsing and applying to join as a tutor are free.'],
                ['q'=>'How do I contact support?', 'a'=>'Use the Contact page to send a message to our team.'],
            ] as $faq)
            <div class="border border-[#E6E1F2] rounded-2xl overflow-hidden" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" class="w-full text-left px-5 py-4 flex items-center justify-between gap-3 hover:bg-brand-50 transition-colors">
                    <span class="font-semibold text-sm text-[#1B1836]">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-brand-600 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition:enter="motion-transition" x-transition:enter-start="motion-from" x-transition:enter-end="motion-to" x-transition:leave="motion-transition" x-transition:leave-start="motion-to" x-transition:leave-end="motion-from" class="px-5 pb-4 text-sm text-[#5F5B7A] leading-relaxed border-t border-[#E6E1F2]">
                    <p class="pt-4">{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
