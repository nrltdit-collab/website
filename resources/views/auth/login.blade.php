<x-guest-layout>
    <x-slot name="title">Sign In</x-slot>

    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 border border-blue-200/80 text-[11px] font-bold uppercase tracking-wider text-royal-600">
            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
            Admin Portal
        </span>
        <h1 class="font-display font-extrabold text-2xl text-navy-950 mt-3 tracking-tight">
            Sign in to Dashboard
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Review submitted pre-qualification leads and contact inquiries.
        </p>
    </div>

    <x-auth-session-status class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-medium text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">{{ __('Email Address') }}</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@trustbridgefunding.com"
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 placeholder:text-slate-400 focus:border-royal-600 focus:ring-2 focus:ring-royal-600/20 focus:outline-none transition"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-600" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-slate-700">{{ __('Password') }}</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-royal-600 hover:text-royal-700 hover:underline">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 placeholder:text-slate-400 focus:border-royal-600 focus:ring-2 focus:ring-royal-600/20 focus:outline-none transition"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-600" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-royal-600 shadow-xs focus:ring-royal-600/30"
                >
                <span class="ms-2 text-xs font-medium text-slate-600">{{ __('Keep me signed in') }}</span>
            </label>
        </div>

        @if (config('services.turnstile.site_key'))
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
            <div class="cf-turnstile w-full" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light" data-size="flexible"></div>
            <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1.5 text-xs text-rose-600" />
        @endif

        <button
            type="submit"
            class="w-full py-3 px-5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
        >
            <span>{{ __('Sign In') }}</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </form>
</x-guest-layout>
