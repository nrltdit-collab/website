@php
    $globalGroups = array_filter($schema, fn ($group) => empty($group['page']));
    $pageGroups = array_filter($schema, fn ($group) => ! empty($group['page']));
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight">
                    Site Settings
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Pick a section to edit — every change is published live the moment you press Save
                </p>
            </div>
            <a href="{{ route('frontend.home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                <i data-lucide="external-link" class="w-4 h-4"></i>
                <span>View Site</span>
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-6xl mx-auto space-y-9">

            @if (session('status') === 'settings-updated')
                <div class="flex items-start gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-4.5 h-4.5"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-emerald-800">Settings saved</p>
                        <p class="text-xs text-emerald-600 mt-0.5">Your changes are live on the website now.</p>
                    </div>
                </div>
            @endif

            <!-- Global settings -->
            <section>
                <div class="flex items-end justify-between gap-4 mb-4">
                    <div>
                        <h3 class="font-display font-extrabold text-sm text-navy-950 uppercase tracking-wider">Global settings</h3>
                        <p class="text-xs text-slate-500 mt-1">Brand, contact details, and copy shared across the whole website</p>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 shrink-0">{{ count($globalGroups) }} sections</span>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($globalGroups as $groupKey => $group)
                        <a
                            href="{{ route('settings.group', $groupKey) }}"
                            class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-5 hover:border-royal-400 hover:shadow-xl hover:shadow-royal-600/5 transition-all"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <span class="w-11 h-11 rounded-xl bg-royal-50 text-royal-600 flex items-center justify-center shrink-0 group-hover:bg-royal-600 group-hover:text-white transition">
                                    <i data-lucide="{{ \App\Models\Setting::groupIcon($groupKey) }}" class="w-5 h-5"></i>
                                </span>
                                <span class="text-[10px] font-bold px-2 py-1 rounded-full bg-slate-100 text-slate-500 shrink-0">
                                    {{ count($group['fields']) }} fields
                                </span>
                            </div>
                            <h4 class="mt-4 font-display font-extrabold text-sm text-navy-950">{{ $group['label'] }}</h4>
                            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed flex-1">{{ $group['desc'] ?? 'Edit this section of the website.' }}</p>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-bold text-royal-600">
                                Open section
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- Page content -->
            <section>
                <div class="flex items-end justify-between gap-4 mb-4">
                    <div>
                        <h3 class="font-display font-extrabold text-sm text-navy-950 uppercase tracking-wider">Page content</h3>
                        <p class="text-xs text-slate-500 mt-1">Headlines, sections, and forms shown on each page of the website</p>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 shrink-0">{{ count($pageGroups) }} pages</span>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($pageGroups as $groupKey => $group)
                        <a
                            href="{{ route('settings.group', $groupKey) }}"
                            class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-5 hover:border-royal-400 hover:shadow-xl hover:shadow-royal-600/5 transition-all"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <span class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                                    <i data-lucide="{{ \App\Models\Setting::groupIcon($groupKey) }}" class="w-5 h-5"></i>
                                </span>
                                <span class="text-[10px] font-bold px-2 py-1 rounded-full bg-slate-100 text-slate-500 shrink-0">
                                    {{ count($group['fields']) }} fields
                                </span>
                            </div>
                            <h4 class="mt-4 font-display font-extrabold text-sm text-navy-950">{{ $group['label'] }}</h4>
                            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed flex-1">{{ $group['desc'] ?? 'Copy displayed on this page of the website.' }}</p>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-bold text-royal-600">
                                Open section
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </a>
                    @endforeach
                </div>

                <p class="mt-4 text-[11px] text-slate-400 flex items-center gap-1.5">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    More pages are added here as their content is connected to the CMS.
                </p>
            </section>

        </div>
    </div>
</x-app-layout>
