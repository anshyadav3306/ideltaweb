<x-layouts.tutor title="Payments">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-ink">Payments</h2>
        <p class="mt-1 text-sm text-muted">View student payment activity for your sessions.</p>
    </div>

    <div class="mb-6 rounded-2xl border border-brand-200 bg-brand-50 p-4 text-sm leading-6 text-brand-800">
        Student payments are collected by iDelta. The admin team records mentor payouts after sending them manually; this page does not mean the displayed amount has been paid to you.
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Paid by students" :value="'₹'.number_format($paidAmount / 100, 2)" description="Confirmed student payments collected through iDelta." />
        <x-stat-card label="Payments in progress" :value="'₹'.number_format($inProgressAmount / 100, 2)" description="Created or authorized payments awaiting final confirmation." />
    </div>

    @if($payments->isEmpty())
        <x-empty-state title="No payment activity yet" description="Payments for your scheduled sessions will appear here when students start checkout." action="View sessions" :href="route('tutor.sessions')" />
    @else
        <div class="space-y-3">
            @foreach($payments as $payment)
                <article class="rounded-2xl border border-line bg-white p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="font-bold text-ink">{{ $payment->booking?->enquiry?->subject?->name ?? 'Session' }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $payment->student?->name ?? 'Student' }} · {{ $payment->created_at->format('D, j M Y · g:i A') }}</p>
                            <p class="mt-2 text-sm text-muted">{{ $payment->booking?->mode?->value === 'home' ? 'Home tuition' : 'Online session' }}</p>
                        </div>
                        <div class="text-left sm:text-right">
                            <p class="font-bold text-ink">₹{{ number_format($payment->amount_minor / 100, 2) }}</p>
                            <p class="mt-1 text-sm font-semibold {{ $payment->status === 'paid' ? 'text-green-700' : 'text-muted' }}">{{ str($payment->status)->replace('_', ' ')->title() }}</p>
                            @if($payment->paid_at)<p class="mt-1 text-xs text-muted">Paid {{ $payment->paid_at->format('j M Y · g:i A') }}</p>@endif
                            @if($payment->status === 'paid')<p class="mt-1 text-xs {{ $payment->payout ? 'font-semibold text-green-700' : 'text-muted' }}">{{ $payment->payout ? 'Mentor payout recorded' : 'Mentor payout not yet recorded' }}</p>@endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-5">{{ $payments->links() }}</div>
    @endif
</x-layouts.tutor>
