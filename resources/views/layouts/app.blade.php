<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ \App\Models\Setting::brandName() }} · CMS</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-display antialiased bg-slate-100 text-navy-950" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <div class="lg:pl-64 flex min-h-screen flex-col">
                <!-- Mobile Top Bar -->
                <div class="lg:hidden sticky top-0 z-30 flex h-14 items-center justify-between gap-3 bg-navy-950 px-4 text-white shadow-sm">
                    <a href="{{ route('dashboard') }}" class="font-display font-extrabold text-sm tracking-tight truncate">
                        {{ \App\Models\Setting::brandName() }}
                    </a>
                    <button
                        type="button"
                        x-on:click="sidebarOpen = ! sidebarOpen"
                        class="rounded-lg border border-white/20 p-2 text-white hover:bg-white/10 transition"
                        aria-label="Toggle navigation"
                    >
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>
                </div>

                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-slate-200 bg-white lg:sticky lg:top-0 z-20 shadow-xs">
                        <div class="px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
