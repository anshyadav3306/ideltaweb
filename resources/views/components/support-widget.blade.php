@php
    $guideTopics = [
        ['keywords' => ['demo'], 'answer' => 'Open an online mentor profile and select Book Demo. Sign in with a student account to send the request.', 'url' => route('tutors'), 'label' => 'Find mentors'],
        ['keywords' => ['price', 'cost', 'fee', 'payment'], 'answer' => 'Mentors set their tuition fees. Online rates appear per minute where listed. See the pricing page for payment details.', 'url' => route('pricing'), 'label' => 'View pricing'],
        ['keywords' => ['subject', 'class', 'board'], 'answer' => 'Browse the subject catalogue to explore subjects by class and board.', 'url' => route('subjects'), 'label' => 'Browse subjects'],
        ['keywords' => ['become', 'join', 'apply', 'mentor account'], 'answer' => 'To join as a mentor, register a mentor account and complete your profile for review.', 'url' => route('register.mentor'), 'label' => 'Register as a mentor'],
        ['keywords' => ['contact', 'support', 'help', 'call'], 'answer' => 'Use the support button to request a callback, or visit the contact page to send a message.', 'url' => route('contact'), 'label' => 'Contact iDelta'],
        ['keywords' => ['mentor', 'tutor', 'tuition'], 'answer' => 'Find a mentor by subject, class, board, area or teaching mode. Open a profile to see the details.', 'url' => route('tutors'), 'label' => 'Find mentors'],
    ];
    $callbackErrors = $errors->getBag('callback');
    $initialPanel = $callbackErrors->any() || session('callback_status') ? 'support' : '';
@endphp

<div x-data="supportWidget(@js($guideTopics), @js($initialPanel))" @keydown.escape="panel = ''"
     class="fixed bottom-4 right-4 z-40 flex max-w-[calc(100vw-2rem)] flex-col items-end gap-2 sm:bottom-6 sm:right-6">
    <section x-show="panel === 'support'" x-cloak x-transition.opacity id="support-panel" aria-label="Contact support"
             class="w-80 max-w-full overflow-y-auto rounded-2xl border border-line bg-white p-5 shadow-xl"
             style="max-height: calc(100dvh - 8rem)">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-extrabold text-ink">Need help?</h2>
            <button type="button" @click="panel = ''" aria-label="Close support" class="rounded-lg px-2 py-1 text-lg text-muted">×</button>
        </div>
        <p class="mt-1 text-sm leading-6 text-muted">Call iDelta or request a callback from our team.</p>
        <a href="tel:+{{ preg_replace('/\D+/', '', config('idelta.phone')) }}"
           class="mt-4 flex min-h-11 items-center justify-center gap-2 rounded-xl border border-line bg-brand-50 px-3 text-sm font-bold text-brand-700">
            {{ config('idelta.phone') }}
        </a>
        <div class="my-3 flex items-center gap-3 text-xs text-muted"><span class="h-px flex-1 bg-line"></span>or<span class="h-px flex-1 bg-line"></span></div>
        @if(session('callback_status'))
            <p role="status" class="mb-3 rounded-xl bg-brand-50 p-3 text-sm font-semibold text-brand-700">{{ session('callback_status') }}</p>
        @endif
        @if($callbackErrors->any())
            <ul role="alert" class="mb-3 list-disc rounded-xl bg-brand-50 p-3 pl-7 text-sm text-ink">
                @foreach($callbackErrors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        <form method="POST" action="{{ route('support.callback') }}" class="space-y-2">
            @csrf
            <label for="callback-name" class="sr-only">Full name</label>
            <input id="callback-name" name="callback_name" value="{{ old('callback_name') }}" required maxlength="255" autocomplete="name" placeholder="Full name"
                   class="min-h-11 w-full rounded-xl border border-line px-3 text-sm text-ink">
            <label for="callback-phone" class="sr-only">Phone number</label>
            <input id="callback-phone" name="callback_phone" value="{{ old('callback_phone') }}" required type="tel" autocomplete="tel" placeholder="Phone number"
                   class="min-h-11 w-full rounded-xl border border-line px-3 text-sm text-ink">
            <button class="min-h-11 w-full rounded-xl bg-brand-600 px-3 text-sm font-bold text-white hover:bg-brand-700">Request a callback</button>
        </form>
    </section>

    <section x-show="panel === 'guide'" x-cloak x-transition.opacity id="guide-panel" aria-label="iDelta Guide"
             class="flex w-96 max-w-full flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-xl"
             style="max-height: calc(100dvh - 8rem)">
        <header class="flex items-center justify-between border-b border-line bg-brand-50 p-4">
            <div>
                <h2 class="font-extrabold text-brand-700">iDelta Guide</h2>
                <p class="text-xs text-muted">Quick answers about iDelta</p>
            </div>
            <button type="button" @click="panel = ''" aria-label="Close iDelta Guide" class="rounded-lg px-2 py-1 text-lg text-muted">×</button>
        </header>
        <div x-ref="conversation" class="min-h-0 overflow-y-auto p-4" aria-live="polite">
            <p class="font-bold text-ink">Hi, I’m iDelta Guide.</p>
            <p class="mt-1 text-sm text-muted">Choose a question or type your own.</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <template x-for="suggestion in ['How do I find a mentor?', 'What subjects are available?', 'How much does it cost?', 'How do I book a demo?', 'How do I become a mentor?', 'How do I contact support?']" :key="suggestion">
                    <button type="button" @click="ask(suggestion)" class="rounded-full border border-line px-3 py-2 text-left text-xs font-semibold text-brand-700 hover:bg-brand-50" x-text="suggestion"></button>
                </template>
            </div>
            <template x-for="(message, index) in messages" :key="index">
                <div class="mt-4 space-y-2 text-sm">
                    <p class="rounded-xl bg-brand-100 p-3 font-semibold text-ink" x-text="message.question"></p>
                    <div class="rounded-xl border border-line p-3 text-muted">
                        <p x-text="message.answer"></p>
                        <template x-if="message.url"><a :href="message.url" class="mt-2 inline-block font-semibold text-brand-700 underline" x-text="message.label"></a></template>
                    </div>
                </div>
            </template>
        </div>
        <form @submit.prevent="ask(question)" class="flex gap-2 border-t border-line p-3">
            <label for="guide-question" class="sr-only">Ask iDelta Guide</label>
            <input id="guide-question" x-model="question" maxlength="300" placeholder="Ask iDelta Guide…" class="min-h-11 min-w-0 flex-1 rounded-xl border border-line px-3 text-sm">
            <button type="submit" class="rounded-xl bg-brand-600 px-4 text-sm font-bold text-white hover:bg-brand-700">Send</button>
        </form>
    </section>

    <button type="button" @click="toggle('support')" :aria-expanded="panel === 'support'" aria-controls="support-panel"
            class="inline-flex min-h-11 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-bold text-ink shadow-lg hover:bg-brand-50">
        <svg class="h-4 w-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3l2 5-2 2a15 15 0 006 6l2-2 5 2v3a2 2 0 01-2 2C10 21 3 14 3 5z"/></svg>
        Having trouble?
    </button>
    <button type="button" @click="toggle('guide')" :aria-expanded="panel === 'guide'" aria-controls="guide-panel"
            class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-600 px-4 text-sm font-bold text-white shadow-lg hover:bg-brand-700">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 17H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v9a2 2 0 01-2 2h-6l-4 4z"/></svg>
        iDelta Guide
    </button>
</div>
