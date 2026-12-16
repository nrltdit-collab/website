@php
    $groupIcons = [
        'branding' => 'palette',
        'contact' => 'phone',
        'footer' => 'layout-template',
        'seo' => 'search',
        'home' => 'home',
        'cards' => 'layout-grid',
        'trust' => 'shield-check',
        'cta' => 'badge-percent',
        'page_contact' => 'message-square',
        'page_faq' => 'help-circle',
    ];
    $imageLabels = [
        'header_logo' => 'Header Logo',
        'footer_logo' => 'Footer Logo',
        'favicon' => 'Favicon',
    ];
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
                    Every change is published live the moment you press Save
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-8" x-data="{ tab: '{{ array_key_first($schema) }}' }">
        <div class="max-w-5xl mx-auto space-y-6">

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

            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Tab Bar -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-1.5 flex flex-wrap gap-1.5 items-center">
                    @foreach ($globalGroups as $groupKey => $group)
                        <button
                            type="button"
                            x-on:click="tab = '{{ $groupKey }}'"
                            :class="tab === '{{ $groupKey }}'
                                ? 'bg-navy-950 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-100'"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-2"
                        >
                            <i data-lucide="{{ $groupIcons[$groupKey] ?? 'circle' }}" class="w-4 h-4"></i>
                            <span>{{ $group['label'] }}</span>
                        </button>
                    @endforeach

                    @if ($pageGroups)
                        <div class="ml-auto flex items-center gap-2 pr-2">
                            <label for="page-picker" class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Page content</label>
                            <select
                                id="page-picker"
                                x-model="tab"
                                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-navy-950 cursor-pointer focus:border-royal-600 focus:outline-none"
                            >
                                <option value="" disabled>Choose a page…</option>
                                @foreach ($pageGroups as $groupKey => $group)
                                    <option value="{{ $groupKey }}">{{ $group['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>

                <!-- Panels -->
                @foreach ($schema as $groupKey => $group)
                    <div
                        x-show="tab === '{{ $groupKey }}'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8"
                    >
                        <div class="mb-6 pb-5 border-b border-slate-100">
                            <h3 class="font-display font-extrabold text-lg text-navy-950">{{ $group['label'] }}</h3>
                            <p class="text-xs text-slate-500 mt-1">
                                @if (! empty($group['page']))
                                    {{ $group['desc'] ?? 'Copy displayed on this page of the website.' }}
                                @elseif ($groupKey === 'branding')
                                    Upload your own logo to replace the default “Trust Bridge Funding” text + icon in the header and footer.
                                @elseif ($groupKey === 'contact')
                                    Phone, email, and office details shown across the site. Social links appear in the footer only when filled in.
                                @elseif ($groupKey === 'footer')
                                    Footer copy, legal disclosure, and copyright line.
                                @elseif ($groupKey === 'seo')
                                    Fallback meta tags for pages without their own title or description.
                                @else
                                    {{ $group['desc'] ?? 'All headline copy, stats, FAQs, and calls-to-action on the homepage.' }}
                                @endif
                            </p>
                        </div>

                        {{-- Logo upload cards (branding group only) --}}
                        @if ($groupKey === 'branding')
                            <div class="grid sm:grid-cols-3 gap-4 mb-7 pb-7 border-b border-slate-100">
                                @foreach ($imageLabels as $imageKey => $imageLabel)
                                    @php($imageUrl = \App\Models\Setting::imageUrl($imageKey))
                                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4">
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="text-xs font-bold text-slate-700">{{ $imageLabel }}</span>
                                            @if ($imageUrl)
                                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold">Uploaded</span>
                                            @else
                                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-200 text-slate-500 font-bold">Default</span>
                                            @endif
                                        </div>

                                        <div class="h-20 mb-3 flex items-center justify-center bg-white rounded-xl border border-slate-200 overflow-hidden px-3">
                                            @if ($imageUrl)
                                                <img src="{{ $imageUrl }}" alt="{{ $imageLabel }}" class="max-h-14 max-w-full object-contain" />
                                            @else
                                                <span class="text-[11px] text-slate-400">No upload — default in use</span>
                                            @endif
                                        </div>

                                        <input
                                            type="file"
                                            name="files[{{ $imageKey }}]"
                                            accept="image/png,image/jpeg,image/webp"
                                            class="block w-full text-[11px] text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-navy-950 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-white hover:file:bg-royal-600 cursor-pointer"
                                        />

                                        @if ($imageUrl)
                                            <label class="mt-2.5 flex items-center gap-2 text-[11px] font-semibold text-slate-600 cursor-pointer">
                                                <input type="checkbox" name="remove[{{ $imageKey }}]" value="1" class="rounded border-slate-300 text-royal-600 focus:ring-royal-500" />
                                                Remove current image
                                            </label>
                                        @endif

                                        @error('files.'.$imageKey)
                                            <p class="mt-2 text-[11px] font-semibold text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="grid sm:grid-cols-2 gap-5">
                            @foreach ($group['fields'] as $key => $field)
                                @if (($field['type'] ?? 'text') === 'image')
                                    @continue
                                @endif

                                @php($value = old('settings.'.$key, \App\Models\Setting::value($key)))
                                <div class="{{ ($field['type'] ?? 'text') === 'textarea' ? 'sm:col-span-2' : '' }}">
                                    <label for="setting-{{ $key }}" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        {{ $field['label'] }}
                                        @if (! empty($field['required']))
                                            <span class="text-royal-600">*</span>
                                        @endif
                                    </label>

                                    @if (($field['type'] ?? 'text') === 'textarea')
                                        <textarea
                                            id="setting-{{ $key }}"
                                            name="settings[{{ $key }}]"
                                            rows="3"
                                            maxlength="{{ $field['max'] ?? 5000 }}"
                                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition"
                                        >{{ $value }}</textarea>
                                    @else
                                        <input
                                            id="setting-{{ $key }}"
                                            type="{{ in_array($field['type'] ?? 'text', ['url', 'email']) ? $field['type'] : 'text' }}"
                                            name="settings[{{ $key }}]"
                                            value="{{ $value }}"
                                            maxlength="{{ $field['max'] ?? 500 }}"
                                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition"
                                        />
                                    @endif

                                    @if (! empty($field['help']))
                                        <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">{{ $field['help'] }}</p>
                                    @endif

                                    @error('settings.'.$key)
                                        <p class="mt-1.5 text-[11px] font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Save Bar -->
                <div class="sticky bottom-4 z-10">
                    <div class="flex items-center justify-between gap-4 rounded-2xl bg-navy-950 text-white px-5 py-4 shadow-xl shadow-navy-950/20 border border-white/10">
                        <p class="text-xs text-slate-300 hidden sm:block">
                            <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1.5 -mt-0.5 text-blue-300"></i>
                            Changes apply site-wide immediately after saving.
                        </p>
                        <button
                            type="submit"
                            class="ml-auto inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-500 text-white text-sm font-bold transition cursor-pointer"
                        >
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Save Changes</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
