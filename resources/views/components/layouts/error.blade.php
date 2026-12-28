@props(['code', 'title', 'description'])
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $code }} · iDelta</title><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1"><link rel="shortcut icon" href="{{ asset('favicon.svg') }}?v=1">@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="grid min-h-screen place-items-center bg-[#F6F2FF] px-4 py-10 font-sans text-ink">
    <main class="w-full max-w-lg rounded-3xl border border-line bg-white p-8 text-center shadow-sm sm:p-10">
        <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#6425D9]">iDelta</a>
        <p class="mt-8 text-sm font-bold uppercase tracking-wide text-[#6425D9]">{{ $code }}</p>
        <h1 class="mt-2 text-2xl font-extrabold text-ink">{{ $title }}</h1>
        <p class="mt-3 text-sm leading-6 text-muted">{{ $description }}</p>
        <a href="{{ route('home') }}" class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-[#6425D9] px-5 text-sm font-semibold text-white hover:bg-[#5018B5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#6425D9]">Back to iDelta</a>
    </main>
</body></html>
