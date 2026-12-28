<x-layouts.student title="Razorpay checkout">
    <div class="mx-auto max-w-xl">
        <a href="{{ route('student.sessions.index', ['tab' => 'upcoming']) }}" class="text-sm font-semibold text-brand-700 hover:underline">← Upcoming sessions</a>
        <section class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-7">
            <h2 class="text-xl font-extrabold text-ink">Confirm session payment</h2>
            <p class="mt-2 text-sm text-muted">{{ $booking->enquiry?->subject?->name ?? ($booking->mode?->value === 'home' ? 'Home tuition' : 'Online session') }} with {{ $booking->tutor?->user?->name ?? 'your mentor' }}.</p>
            <div class="mt-5 rounded-xl bg-[#F6F2FF] p-4">
                <p class="text-sm text-muted">{{ $booking->mode?->value === 'home' ? 'Monthly home tuition fee' : 'Session fee' }}</p>
                <p class="mt-1 text-2xl font-extrabold text-ink">₹{{ number_format($payment->amount_minor / 100, 2) }}</p>
            </div>
            @if(session('status'))<p role="status" class="mt-4 rounded-xl bg-brand-50 p-3 text-sm text-brand-800">{{ session('status') }}</p>@endif
            @error('payment')<p role="alert" class="mt-4 rounded-xl border border-brand-200 bg-brand-50 p-3 text-sm text-brand-800">{{ $message }}</p>@enderror

            @if($payment->status === 'paid')
                <p class="mt-5 font-semibold text-green-700">Payment confirmed.</p>
                <a href="{{ route('student.sessions.index', ['tab' => 'upcoming']) }}" class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-brand-600 px-4 text-sm font-semibold text-white">Return to session</a>
            @else
                <p class="mt-4 text-xs leading-5 text-muted">Payment is processed by Razorpay for iDelta. iDelta does not add a platform fee.</p>
                @if($booking->mode?->value === 'home')<p class="mt-2 text-xs leading-5 text-muted">iDelta collects this home tuition payment. Mentor payout is handled separately by iDelta.</p>@endif
                <button id="razorpay-pay" type="button" class="mt-5 min-h-12 w-full rounded-xl bg-brand-600 px-5 font-bold text-white hover:bg-brand-700">Continue to secure payment</button>
                <p id="razorpay-error" role="alert" class="mt-3 hidden text-sm text-brand-800"></p>
                <form id="razorpay-verify" method="POST" action="{{ route('student.payments.verify', $booking) }}" class="hidden">@csrf
                    <input name="razorpay_payment_id"><input name="razorpay_order_id"><input name="razorpay_signature">
                </form>
            @endif
        </section>
    </div>
    @if($payment->status !== 'paid')
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script>
            document.getElementById('razorpay-pay').addEventListener('click', function () {
                const options = {
                    key: @js($keyId),
                    amount: @js($payment->amount_minor),
                    currency: @js($payment->currency),
                    name: 'iDelta',
                    description: @js(($booking->mode?->value === 'home' ? 'Home tuition' : 'Online').' session'),
                    order_id: @js($payment->provider_order_id),
                    prefill: { name: @js(auth()->user()->name), email: @js(auth()->user()->email) },
                    theme: { color: '#6425D9' },
                    handler: function (response) {
                        const form = document.getElementById('razorpay-verify');
                        Object.entries(response).forEach(([key, value]) => {
                            const input = form.elements.namedItem(key);
                            if (input) input.value = value;
                        });
                        form.requestSubmit();
                    },
                    modal: {
                        ondismiss: function () {
                            const error = document.getElementById('razorpay-error');
                            error.textContent = 'Checkout closed. No payment was confirmed. You can try again when you are ready.';
                            error.classList.remove('hidden');
                        }
                    }
                };
                if (!window.Razorpay) {
                    const error = document.getElementById('razorpay-error');
                    error.textContent = 'Razorpay could not load. Check your connection and try again.';
                    error.classList.remove('hidden');
                    return;
                }
                const checkout = new window.Razorpay(options);
                checkout.on('payment.failed', function () {
                    const error = document.getElementById('razorpay-error');
                    error.textContent = 'Payment was not completed. You can try again.';
                    error.classList.remove('hidden');
                });
                checkout.open();
            });
        </script>
    @endif
</x-layouts.student>
