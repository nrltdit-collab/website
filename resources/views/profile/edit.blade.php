<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight">
                    Profile
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Manage your account information, password, and security
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-7">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-7">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-white rounded-2xl border border-red-100 shadow-xs p-5 sm:p-7">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
