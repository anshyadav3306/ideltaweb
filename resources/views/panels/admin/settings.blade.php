<x-layouts.admin title="Settings">
    <section class="max-w-2xl rounded-2xl border border-line bg-white p-5 sm:p-6">
        <h2 class="text-2xl font-extrabold text-ink">Request settings</h2>
        <p class="mt-2 text-sm leading-6 text-muted">Set how long a new request remains open for a mentor to respond.</p>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="expiry_hours" class="block text-sm font-semibold text-ink">Request expiry in hours</label>
                <input id="expiry_hours" name="expiry_hours" type="number" min="1" max="720" required
                    value="{{ old('expiry_hours', $expiryHours) }}"
                    class="mt-1 min-h-11 w-full rounded-xl border border-line px-3 focus:outline-brand-600">
                <p class="mt-2 text-sm text-muted">Changes apply to new requests. Existing expiry times stay the same.</p>
            </div>
            <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Save settings</button>
        </form>
    </section>
</x-layouts.admin>
