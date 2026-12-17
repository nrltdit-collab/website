@php
    $valueFor = function (string $key) use ($option): string {
        if (in_array($key, ['name', 'slug', 'meta_title'], true)) {
            return (string) ($option->{$key} ?? '');
        }
        if ($key === 'meta_desc') {
            return (string) ($option->meta_description ?? '');
        }
        if (str_starts_with($key, 'card_')) {
            return (string) (($option->card ?? [])[substr($key, 5)] ?? '');
        }

        return (string) (($option->content ?? [])[$key] ?? '');
    };
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <a href="{{ route($family . '.index') }}" class="mt-0.5 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-navy-950 hover:bg-slate-50 transition shrink-0">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">{{ $title }}</span>
                </a>
                <div class="min-w-0">
                    <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight">
                        {{ $isNew ? 'Add new' : 'Edit' }}
                        @unless ($isNew)
                            <span class="text-slate-400 font-bold">— {{ $option->name }}</span>
                        @endunless
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Fill in each section below — the shared template turns it into the live page.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <form action="{{ $isNew ? route($family . '.store') : route($family . '.update', $option) }}" method="POST" class="max-w-4xl mx-auto space-y-6 pb-24">
            @csrf
            @unless ($isNew)
                @method('PUT')
            @endunless

            @if (session('status') === 'option-saved')
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4">
                    <p class="text-sm font-bold text-emerald-800">Saved</p>
                    <p class="text-xs text-emerald-600 mt-0.5">Your changes are live on the website now.</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-4">
                    <p class="text-sm font-bold text-red-700">Please fix the highlighted fields.</p>
                    <ul class="mt-2 text-xs text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @foreach ($sections as $section => $fields)
                <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    <h3 class="font-display font-extrabold text-sm text-navy-950 uppercase tracking-wider">{{ $section }}</h3>
                    <div class="mt-4 grid sm:grid-cols-2 gap-4">
                        @foreach ($fields as $key => [$label, $type])
                            <div class="{{ $type === 'textarea' ? 'sm:col-span-2' : '' }}">
                                <label for="field-{{ $key }}" class="block text-xs font-bold text-slate-700 mb-1.5">{{ $label }}</label>
                                @if ($type === 'textarea')
                                    <textarea
                                        id="field-{{ $key }}"
                                        name="data[{{ $key }}]"
                                        rows="3"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/40 focus:border-royal-500"
                                    >{{ old('data.' . $key, $valueFor($key)) }}</textarea>
                                @else
                                    <input
                                        id="field-{{ $key }}"
                                        type="text"
                                        name="data[{{ $key }}]"
                                        value="{{ old('data.' . $key, $valueFor($key)) }}"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/40 focus:border-royal-500"
                                    />
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <label class="flex items-center gap-3">
                    <input type="hidden" name="published" value="0" />
                    <input
                        type="checkbox"
                        name="published"
                        value="1"
                        @checked(old('published', $option->published ?? true))
                        class="w-4 h-4 rounded border-slate-300 text-royal-600 focus:ring-royal-500"
                    />
                    <span class="text-sm font-bold text-navy-950">Published</span>
                    <span class="text-xs text-slate-500">— visible on the website at its URL</span>
                </label>
            </section>

            <div class="fixed bottom-0 left-0 right-0 lg:left-[256px] bg-white/95 backdrop-blur border-t border-slate-200 px-4 sm:px-6 lg:px-8 py-3.5 z-30">
                <div class="max-w-4xl mx-auto flex items-center justify-end gap-3">
                    <a href="{{ route($family . '.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-navy-950 hover:bg-slate-50 transition">Cancel</a>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-navy-950 text-white text-xs font-bold hover:bg-navy-800 transition">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Save</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
