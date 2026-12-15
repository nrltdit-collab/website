<x-guest-layout>
    <x-slot name="title">Verify Email</x-slot>

    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 border border-blue-200/80 text-[11px] font-bold uppercase tracking-wider text-royal-600">
            <i data-lucide="mail-check" class="w-3.5 h-3.5"></i>
            Email Verification
        </span>
        <h1 class="font-display font-extrabold text-2xl text-navy-950 mt-3 tracking-tight">
            Verify your email address
        </h1>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
            Before getting started, please verify your email address by clicking the link we emailed to you.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-medium text-emerald-700">
            {{ __('A new verification link has been sent to your email address.') }}
        </div>
    @endif

    <div class="flex items-center justify-between gap-3 pt-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button
                type="submit"
                class="py-2.5 px-4 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-xs shadow-md shadow-royal-600/20 transition cursor-pointer"
            >
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="text-xs font-semibold text-slate-500 hover:text-navy-950 underline cursor-pointer"
            >
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
