<x-guest-layout>
    <x-slot name="title">Reset Password</x-slot>

    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 border border-blue-200/80 text-[11px] font-bold uppercase tracking-wider text-royal-600">
            <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
            Account Recovery
        </span>
        <h1 class="font-display font-extrabold text-2xl text-navy-950 mt-3 tracking-tight">
            Forgot your password?
        </h1>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
            Enter your account email address and we will send you a secure password reset link.
        </p>
    </div>

    <x-auth-session-status class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-medium text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                placeholder="admin@trustbridgefunding.com"
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 placeholder:text-slate-400 focus:border-royal-600 focus:ring-2 focus:ring-royal-600/20 focus:outline-none transition"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-600" />
        </div>

        <button
            type="submit"
            class="w-full py-3 px-5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
        >
            <span>{{ __('Send Password Reset Link') }}</span>
            <i data-lucide="send" class="w-4 h-4"></i>
        </button>

        <div class="text-center pt-1">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-royal-600 hover:text-royal-700 hover:underline">
                &larr; Back to Sign In
            </a>
        </div>
    </form>
</x-guest-layout>
