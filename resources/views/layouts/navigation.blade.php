@php
    $brandName = \App\Models\Setting::brandName();
    $brandLogo = \App\Models\Setting::imageUrl('header_logo');
    [$brandLineOne, $brandTagline] = \App\Models\Setting::brandLines();
@endphp

<!-- Fixed Sidebar -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-navy-950 border-r border-white/10 flex flex-col transition-transform duration-200 ease-out"
>
    <!-- Brand -->
    <div class="h-16 px-5 flex items-center border-b border-white/10 shrink-0 bg-gradient-to-br from-white/[0.06] via-transparent to-transparent">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0" aria-label="{{ $brandName }}">
            @if ($brandLogo)
                <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-9 w-auto max-w-[160px] object-contain" />
            @else
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-royal-700 to-royal-500 flex items-center justify-center text-white shrink-0 shadow-lg shadow-royal-600/30">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17h18"/><path d="M5 17V9a7 7 0 0 1 14 0v8"/><path d="M9 17v-5a3 3 0 0 1 6 0v5"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-display font-extrabold text-[13px] tracking-tight text-white leading-none truncate">{{ $brandLineOne }}</span>
                    @if ($brandTagline !== '')
                        <span class="block text-[9px] font-bold tracking-[0.2em] text-blue-400 uppercase mt-1">{{ $brandTagline }}</span>
                    @endif
                </span>
            @endif
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto">
        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Overview</p>

        <a
            href="{{ route('dashboard') }}"
            x-on:click="sidebarOpen = false"
            @class([
                'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition mb-1',
                'bg-gradient-to-r from-royal-600 to-royal-500 text-white shadow-lg shadow-royal-600/25' => request()->routeIs('dashboard'),
                'text-slate-300 hover:text-white hover:bg-white/10' => ! request()->routeIs('dashboard'),
            ])
        >
            <span @class([
                'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition',
                'bg-white/15' => request()->routeIs('dashboard'),
                'bg-white/5 group-hover:bg-white/10' => ! request()->routeIs('dashboard'),
            ])>
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
            </span>
            <span>Dashboard</span>
        </a>

        <a
            href="{{ route('settings.edit') }}"
            x-on:click="sidebarOpen = false"
            @class([
                'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition mb-1',
                'bg-gradient-to-r from-royal-600 to-royal-500 text-white shadow-lg shadow-royal-600/25' => request()->routeIs('settings.*'),
                'text-slate-300 hover:text-white hover:bg-white/10' => ! request()->routeIs('settings.*'),
            ])
        >
            <span @class([
                'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition',
                'bg-white/15' => request()->routeIs('settings.*'),
                'bg-white/5 group-hover:bg-white/10' => ! request()->routeIs('settings.*'),
            ])>
                <i data-lucide="settings" class="w-4 h-4"></i>
            </span>
            <span>Site Settings</span>
        </a>

        <p class="px-3 mt-5 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Content</p>

        <a
            href="{{ route('funding-options.index') }}"
            x-on:click="sidebarOpen = false"
            @class([
                'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition mb-1',
                'bg-gradient-to-r from-royal-600 to-royal-500 text-white shadow-lg shadow-royal-600/25' => request()->routeIs('funding-options.*'),
                'text-slate-300 hover:text-white hover:bg-white/10' => ! request()->routeIs('funding-options.*'),
            ])
        >
            <span @class([
                'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition',
                'bg-white/15' => request()->routeIs('funding-options.*'),
                'bg-white/5 group-hover:bg-white/10' => ! request()->routeIs('funding-options.*'),
            ])>
                <i data-lucide="banknote" class="w-4 h-4"></i>
            </span>
            <span>Funding Options</span>
        </a>

        <a
            href="{{ route('industries.index') }}"
            x-on:click="sidebarOpen = false"
            @class([
                'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition mb-1',
                'bg-gradient-to-r from-royal-600 to-royal-500 text-white shadow-lg shadow-royal-600/25' => request()->routeIs('industries.*'),
                'text-slate-300 hover:text-white hover:bg-white/10' => ! request()->routeIs('industries.*'),
            ])
        >
            <span @class([
                'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition',
                'bg-white/15' => request()->routeIs('industries.*'),
                'bg-white/5 group-hover:bg-white/10' => ! request()->routeIs('industries.*'),
            ])>
                <i data-lucide="store" class="w-4 h-4"></i>
            </span>
            <span>Industries</span>
        </a>

        <a
            href="{{ route('blog.index') }}"
            x-on:click="sidebarOpen = false"
            @class([
                'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition mb-1',
                'bg-gradient-to-r from-royal-600 to-royal-500 text-white shadow-lg shadow-royal-600/25' => request()->routeIs('blog.*'),
                'text-slate-300 hover:text-white hover:bg-white/10' => ! request()->routeIs('blog.*'),
            ])
        >
            <span @class([
                'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition',
                'bg-white/15' => request()->routeIs('blog.*'),
                'bg-white/5 group-hover:bg-white/10' => ! request()->routeIs('blog.*'),
            ])>
                <i data-lucide="newspaper" class="w-4 h-4"></i>
            </span>
            <span>Blog Posts</span>
        </a>

        <p class="px-3 mt-5 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Account</p>

        <a
            href="{{ route('profile.edit') }}"
            x-on:click="sidebarOpen = false"
            @class([
                'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition mb-1',
                'bg-gradient-to-r from-royal-600 to-royal-500 text-white shadow-lg shadow-royal-600/25' => request()->routeIs('profile.*'),
                'text-slate-300 hover:text-white hover:bg-white/10' => ! request()->routeIs('profile.*'),
            ])
        >
            <span @class([
                'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition',
                'bg-white/15' => request()->routeIs('profile.*'),
                'bg-white/5 group-hover:bg-white/10' => ! request()->routeIs('profile.*'),
            ])>
                <i data-lucide="user" class="w-4 h-4"></i>
            </span>
            <span>Profile</span>
        </a>

        <a
            href="{{ route('frontend.home') }}"
            target="_blank"
            rel="noopener"
            x-on:click="sidebarOpen = false"
            class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/10 transition"
        >
            <span class="w-8 h-8 rounded-lg bg-white/5 group-hover:bg-white/10 flex items-center justify-center shrink-0 transition">
                <i data-lucide="external-link" class="w-4 h-4"></i>
            </span>
            <span>View Website</span>
        </a>
    </nav>

    <!-- Footer: theme toggle, user, logout -->
    <div class="border-t border-white/10 p-3 space-y-1 shrink-0">
        <button
            type="button"
            data-theme-toggle
            class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer"
        >
            <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                <i data-lucide="moon" class="w-4 h-4"></i>
            </span>
            <span>Dark mode</span>
        </button>

        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/[0.04] border border-white/5">
            <span class="w-9 h-9 rounded-full bg-gradient-to-br from-royal-600 to-royal-500 text-white text-xs font-bold flex items-center justify-center shrink-0 ring-2 ring-white/10">
                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </span>
            <span class="min-w-0">
                <span class="block text-xs font-bold text-white truncate">{{ Auth::user()->name }}</span>
                <span class="block text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</span>
            </span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer"
            >
                <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </span>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Overlay -->
<div
    x-show="sidebarOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-on:click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-navy-950/60 backdrop-blur-sm lg:hidden"
></div>
