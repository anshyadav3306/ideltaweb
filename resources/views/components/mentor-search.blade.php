@props(['value' => '', 'id' => 'mentor-search'])

<form method="GET" action="{{ route('tutors') }}" role="search" class="mentor-search">
    <label for="{{ $id }}" class="mb-2 block text-sm font-semibold text-ink">Describe the mentor you need</label>
    <div class="flex items-center gap-2 rounded-full border border-line bg-white p-1.5 pl-4 shadow-sm focus-within:border-brand-600 focus-within:ring-2 focus-within:ring-brand-100">
        <svg class="h-5 w-5 shrink-0 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-width="2" d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
        </svg>
        <input id="{{ $id }}" name="natural" type="search" maxlength="200" required value="{{ $value }}"
               placeholder="Maths teacher for CBSE class 10 under ₹400"
               class="min-w-0 flex-1 bg-transparent py-2 text-sm text-ink placeholder:text-muted focus:outline-none">
        <button type="submit" class="min-h-10 shrink-0 rounded-full bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">Search</button>
    </div>
</form>
