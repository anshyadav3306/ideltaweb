@extends('layouts.public')
@section('title', 'Blog – Study Tips & Learning Guides | iDelta')

@section('content')

{{-- Header --}}
<div class="bg-gradient-to-r from-brand-700 to-brand-500 py-14 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <h1 data-motion-hero class="text-3xl sm:text-4xl font-extrabold mb-3">iDelta Blog</h1>
        <p class="text-brand-100 text-lg max-w-xl">Study tips, exam guides, and learning resources for students and parents in Navi Mumbai.</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-16">
    @if(!empty($posts) && count($posts) > 0)
    <div class="space-y-6">
        @foreach($posts as $post)
        <article class="bg-white rounded-2xl border border-[#E6E1F2] p-6">
            <h2 data-motion-reveal class="font-bold text-lg text-[#1B1836] mb-2">{{ $post->title }}</h2>
            <p class="text-sm text-[#5F5B7A]">{{ $post->excerpt }}</p>
        </article>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-3xl border border-[#E6E1F2] p-10 text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-brand-100 text-brand-600 flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h2 data-motion-reveal class="text-2xl font-extrabold text-[#1B1836] mb-2">Articles Coming Soon</h2>
        <p class="text-sm text-[#5F5B7A] max-w-md mx-auto mb-6">
            We are preparing subject guides and exam resources for students and parents in Navi Mumbai. Check back soon.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('tutors') }}" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-3 rounded-xl text-sm transition-colors">Find a Tutor</a>
            <a href="{{ route('subjects') }}" class="border-2 border-brand-600 text-brand-600 hover:bg-brand-50 font-semibold px-6 py-3 rounded-xl text-sm transition-colors">Browse Subjects</a>
        </div>
    </div>
    @endif
</div>

@endsection
