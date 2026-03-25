<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700|dm-sans:400,500,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top,_#fef3c7,_#fff7ed_35%,_#172554_100%)] font-['DM_Sans'] text-slate-950 antialiased">
        <main class="relative isolate overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-80 bg-[radial-gradient(circle,_rgba(249,115,22,0.35),_transparent_65%)] blur-3xl"></div>
            <div class="absolute right-0 bottom-0 -z-10 h-96 w-96 rounded-full bg-cyan-300/20 blur-3xl"></div>

            <div class="mx-auto flex min-h-screen max-w-7xl items-center px-6 py-12 lg:px-10">
                <div class="grid w-full gap-8 lg:grid-cols-[1.1fr_0.9fr]">
                    <section class="flex flex-col justify-between gap-10 rounded-[2rem] border border-white/40 bg-white/75 p-8 shadow-2xl shadow-slate-950/10 backdrop-blur md:p-10">
                        <div class="space-y-6">
                            <div class="inline-flex items-center rounded-full border border-slate-900/10 bg-white/80 px-4 py-1 text-sm font-medium text-slate-600">
                                Portfolio micro-project
                            </div>

                            <div class="space-y-4">
                                <p class="font-['Space_Grotesk'] text-4xl font-bold tracking-tight text-slate-950 md:text-6xl">
                                    Calculate developer experience from a single start date.
                                </p>

                                <p class="max-w-2xl text-lg leading-8 text-slate-700">
                                    A lightweight portfolio app with a reusable service layer. Drop in your first coding date and the app computes your experience against the current date automatically.
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-4 text-sm text-slate-600 md:grid-cols-3">
                            <div class="rounded-2xl border border-slate-900/10 bg-slate-950 px-5 py-4 text-slate-50">
                                <p class="text-xs uppercase tracking-[0.24em] text-slate-300">Reusable</p>
                                <p class="mt-3 text-base font-medium">Calculation logic lives in a dedicated service.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-900/10 bg-white/80 px-5 py-4">
                                <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Focused</p>
                                <p class="mt-3 text-base font-medium text-slate-900">One job, one screen, immediate output.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-900/10 bg-white/80 px-5 py-4">
                                <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Extendable</p>
                                <p class="mt-3 text-base font-medium text-slate-900">Easy to reuse later for skills or tech stacks.</p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-slate-900/10 bg-slate-950 p-6 text-white shadow-2xl shadow-slate-950/25 md:p-8">
                        <div class="flex h-full flex-col gap-6">
                            <div class="space-y-2">
                                <p class="text-sm uppercase tracking-[0.3em] text-amber-300">Dev Experience Calculator</p>
                                <h1 class="font-['Space_Grotesk'] text-3xl font-bold tracking-tight md:text-4xl">
                                    Start date in. Experience out.
                                </h1>
                            </div>

                            <form method="POST" action="{{ route('experience-calculator.store') }}" data-auto-submit class="space-y-5">
                                @csrf

                                <div class="space-y-2">
                                    <label for="start_date" class="text-sm font-medium text-slate-200">When did you start coding?</label>
                                    <input
                                        id="start_date"
                                        name="start_date"
                                        type="date"
                                        max="{{ $maxDate }}"
                                        value="{{ old('start_date', $startDate) }}"
                                        class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-lg text-white outline-none transition focus:border-cyan-300 focus:bg-white/10"
                                    >
                                    @error('start_date')
                                        <p class="text-sm text-rose-300">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-2xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-300"
                                >
                                    Calculate experience
                                </button>
                            </form>

                            <div class="grid flex-1 gap-4 rounded-[1.75rem] bg-white p-5 text-slate-950 md:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-medium uppercase tracking-[0.24em] text-slate-500">Experience</p>
                                        <p class="mt-3 font-['Space_Grotesk'] text-4xl font-bold tracking-tight md:text-5xl">
                                            {{ $experience?->formattedPeriod() ?? '0 days' }}
                                        </p>
                                    </div>

                                    <div class="rounded-full bg-slate-950 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-300">
                                        As of {{ $experience?->asOf ?? now()->toFormattedDateString() }}
                                    </div>
                                </div>

                                <div class="grid gap-4 md:grid-cols-2">
                                    <div class="rounded-2xl bg-slate-100 p-4">
                                        <p class="text-sm text-slate-500">Total months</p>
                                        <p class="mt-2 text-3xl font-bold">{{ $experience?->totalMonths ?? 0 }}</p>
                                    </div>

                                    <div class="rounded-2xl bg-slate-100 p-4">
                                        <p class="text-sm text-slate-500">Started on</p>
                                        <p class="mt-2 text-lg font-semibold">{{ $experience?->startedOn ?? 'Choose a date' }}</p>
                                    </div>
                                </div>

                                <div class="grid gap-3 md:grid-cols-3">
                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm text-slate-500">Years</p>
                                        <p class="mt-2 text-2xl font-bold">{{ $experience?->years ?? 0 }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm text-slate-500">Months</p>
                                        <p class="mt-2 text-2xl font-bold">{{ $experience?->months ?? 0 }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm text-slate-500">Days</p>
                                        <p class="mt-2 text-2xl font-bold">{{ $experience?->days ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </body>
</html>
