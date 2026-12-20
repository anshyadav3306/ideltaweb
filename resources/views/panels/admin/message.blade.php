<x-layouts.admin title="Contact message">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.messages') }}" class="text-sm font-semibold text-brand-700 hover:underline">← All messages</a>
        <section class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-ink">{{ $message->name }}</h2>
                <x-status-pill :status="$message->status" />
            </div>
            @if($message->email)
            <p class="mt-2 break-all text-sm text-muted">{{ $message->email }}</p>
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('iDelta enquiry follow-up') }}" class="mt-3 inline-flex min-h-11 items-center rounded-xl border border-brand-600 px-4 text-sm font-semibold text-brand-700 hover:bg-brand-50">Reply by email</a>
            @endif
            @if($message->phone)<p class="mt-1 text-sm text-muted">{{ $message->phone }}</p>@endif
            <p class="mt-5 whitespace-pre-line text-sm leading-6 text-ink">{{ $message->message }}</p>
            @if($message->status !== 'resolved')
                <form method="POST" action="{{ route('admin.messages.resolve', $message) }}" class="mt-5">
                    @csrf
                    <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white">Mark resolved</button>
                </form>
            @endif
        </section>
    </div>
</x-layouts.admin>
