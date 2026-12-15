<x-guest-layout>
    <x-slot name="title">Confirm Password</x-slot>

    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 border border-blue-200/80 text-[11px] font-bold uppercase tracking-wider text-royal-600">
            <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
            Security Check
        </span>
        <h1 class="font-display font-extrabold text-2xl text-navy-950 mt-3 tracking-tight">
            Confirm your password
        </h1>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
            This is a secure area of the portal. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">{{ __('Password') }}</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:ring-2 focus:ring-royal-600/20 focus:outline-none transition"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-600" />
        </div>

        <button
            type="submit"
            class="w-full py-3 px-5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
        >
            <span>{{ __('Confirm & Continue') }}</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </form>
</x-guest-layout>
