<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'E-Learning') }}</title>
    @include('partials.head')
</head>
<body class="min-h-screen bg-[#FDFDFC] text-slate-950 antialiased dark:bg-[#0a0a0a] dark:text-white">
    <header class="border-b border-slate-200/80 dark:border-slate-800">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-200">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3 7.5 12 3l9 4.5-9 4.5-9-4.5Z"/><path d="M7 10v5.5c0 1.7 2.2 3.5 5 3.5s5-1.8 5-3.5V10"/>
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight">{{ config('app.name', 'E-Learning') }}</span>
            </a>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                        Mulai Belajar
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="mx-auto grid min-h-[620px] max-w-7xl items-center gap-12 px-6 py-16 lg:grid-cols-[1.05fr_.95fr] lg:px-8">
            <div class="max-w-2xl">
                <div class="mb-6 inline-flex items-center rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-sm font-semibold text-indigo-700">
                    Platform pembelajaran modern
                </div>
                <h1 class="text-5xl font-bold leading-[1.08] tracking-tight text-slate-400 sm:text-6xl">
                    Belajar lebih terarah, <span class="text-indigo-600">langkah demi langkah.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-700">
                    Akses course berkualitas, pantau progress pembelajaran, dan selesaikan materi dengan pengalaman belajar yang sederhana dan fokus.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                            Buka Dashboard
                        </a>
                        <a href="{{ route('student.courses.index') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-800 transition hover:border-indigo-300 hover:text-indigo-600">
                            Jelajahi Course
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-800 transition hover:border-indigo-300 hover:text-indigo-600">
                            Saya sudah punya akun
                        </a>
                    @endauth
                </div>
            </div>

            <div class="relative">
                <div class="relative rounded-2xl border border-slate-200 p-5 dark:border-slate-800">
                    <div class="rounded-xl border border-slate-200 p-6 dark:border-slate-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Progress hari ini</p>
                                <p class="mt-1 text-2xl font-bold">Belajar konsisten</p>
                            </div>
                            <div class="flex size-12 items-center justify-center rounded-full border border-slate-300 dark:border-slate-700">
                                <svg class="size-5 text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-8 h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                            <div class="h-full w-[72%] rounded-full bg-indigo-500"></div>
                        </div>
                        <p class="mt-3 text-right text-sm font-semibold text-indigo-300">72%</p>
                    </div>
                    <div class="grid gap-3 pt-5 sm:grid-cols-2">
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                            <p class="text-sm text-slate-600">Course aktif</p>
                            <p class="mt-2 text-3xl font-bold">4</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                            <p class="text-sm text-slate-600">Materi selesai</p>
                            <p class="mt-2 text-3xl font-bold">18</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
