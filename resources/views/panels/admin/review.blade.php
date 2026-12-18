<x-layouts.admin title="Review details">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.reviews') }}" class="text-sm font-semibold text-brand-700 hover:underline">← All reviews</a>
        <section class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-ink">{{ $review->student?->name ?? 'Student' }}</h2>
                <x-status-pill :status="$review->status" />
            </div>
            <p class="mt-2 text-sm text-muted">Mentor · {{ $review->tutor?->user?->name ?? 'Mentor' }}</p>
            <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach(['Overall' => $review->rating_overall, 'Qualification' => $review->rating_qualification, 'Expertise' => $review->rating_expertise, 'Communication' => $review->rating_communication, 'Value' => $review->rating_value] as $label => $rating)
                    <div class="rounded-xl bg-[#F6F2FF] p-3">
                        <dt class="text-sm text-muted">{{ $label }}</dt>
                        <dd class="font-bold text-ink">{{ $rating }} / 5</dd>
                    </div>
                @endforeach
            </dl>
            @if($review->comment)
                <h3 class="mt-5 font-bold text-ink">Comment</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-muted">{{ $review->comment }}</p>
            @endif
            @if($review->status === 'pending')
                <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="mt-6 flex flex-wrap gap-3">
                    @csrf
                    <button name="status" value="approved" class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white">Approve review</button>
                    <button name="status" value="rejected" class="min-h-11 rounded-xl border border-brand-600 px-5 text-sm font-semibold text-brand-700">Reject review</button>
                </form>
            @endif
        </section>
    </div>
</x-layouts.admin>
