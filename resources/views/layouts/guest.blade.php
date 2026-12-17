<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex,nofollow">

        <title>{{ $title ?? 'Portal Access' }} | Trust Bridge Funding</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/trust-bridge-mark.svg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-display antialiased bg-slate-50 text-navy-950 selection:bg-royal-600 selection:text-white">
        <div class="min-h-screen hero-mesh grid-subtle flex flex-col justify-center items-center px-4 py-10 sm:px-6">
            <a href="{{ route('frontend.home') }}" class="flex items-center gap-3 group mb-7">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-navy-900 via-royal-700 to-royal-500 flex items-center justify-center text-white shadow-md shadow-royal-600/20 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17h18"/><path d="M5 17V9a7 7 0 0 1 14 0v8"/><path d="M9 17v-5a3 3 0 0 1 6 0v5"/></svg>
                </div>
                <div>
                    <span class="font-display font-extrabold text-[19px] tracking-tight text-navy-950 block leading-none">TRUST BRIDGE</span>
                    <span class="text-[10px] font-bold tracking-[0.24em] text-royal-600 uppercase mt-1 block">Funding Portal</span>
                </div>
            </a>

            <div class="w-full sm:max-w-md bg-white rounded-3xl border border-slate-200/95 shadow-2xl shadow-navy-950/10 p-6 sm:p-8 relative overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-navy-900 via-royal-600 to-royal-500"></div>

                {{ $slot }}
            </div>

            <div class="mt-6 flex flex-col items-center gap-2 text-center">
                <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-royal-600"></i>
                    <span>256-bit SSL encrypted &bull; Authorized personnel only</span>
                </p>
                <a href="{{ route('frontend.home') }}" class="text-xs font-semibold text-slate-500 hover:text-royal-600 transition">
                    &larr; Return to Trust Bridge Funding
                </a>
            </div>
        </div>
    </body>
</html>
