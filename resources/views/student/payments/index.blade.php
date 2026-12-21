<x-layouts.student title="Payments">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-ink">Payments</h2>
        <p class="mt-1 text-sm text-muted">Review session payments and open checkout directly from here.</p>
    </div>

    @if($bookings->isEmpty())
        <x-empty-state title="No session payments yet" description="Once a mentor accepts and schedules a session with a confirmed fee, it will appear here." action="View my sessions" :href="route('student.sessions.index')" />
    @else
        <div class="space-y-3">
            @foreach($bookings as $booking)
                @php($payment = $booking->payment)
                @php($canPay = $booking->status === 'scheduled' && $booking->starts_at?->isFuture() && $booking->quoted_fee > 0 && $payment?->status !== 'paid')
                <article class="rounded-2xl border border-line bg-white p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="font-bold text-ink">{{ $booking->enquiry?->subject?->name ?? ($booking->mode?->value === 'home' ? 'Home tuition' : 'Online session') }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $booking->tutor?->user?->name ?? 'Mentor' }} · {{ $booking->starts_at?->format('D, j M Y · g:i A') ?? 'Time to be confirmed' }}</p>
                            <p class="mt-2 font-semibold text-ink">₹{{ number_format($booking->quoted_fee) }}</p>
                        </div>
                        <div class="flex flex-col items-start gap-2 sm:items-end">
                            @if($payment?->status === 'paid')
                                <span class="rounded-full bg-green-50 px-3 py-1 text-sm font-semibold text-green-800">Paid via Razorpay</span>
                            @elseif($canPay)
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-sm font-semibold text-brand-800">Payment due</span>
                                <form method="POST" action="{{ route('student.payments.start', $booking) }}">
                                    @csrf
                                    <button class="inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">Pay through iDelta · Recommended</button>
                                </form>
                            @else
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-sm font-semibold text-brand-800">{{ str($payment?->status ?? 'payment unavailable')->replace('_', ' ')->title() }}</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-5">{{ $bookings->links() }}</div>
    @endif
</x-layouts.student>
