<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <a href="{{ route('dashboard') }}" class="mt-0.5 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-navy-950 hover:bg-slate-50 transition shrink-0">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Dashboard</span>
                </a>
                <div class="min-w-0">
                    <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight">{{ $title }}</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Every page here is rendered from one shared template — add a new one and it goes live at its own URL.
                    </p>
                </div>
            </div>
            <a href="{{ route($family . '.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-navy-950 text-white text-xs font-bold hover:bg-navy-800 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add New</span>
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-4xl mx-auto space-y-4">

            @if (session('status') === 'option-saved')
                <div class="flex items-start gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-4.5 h-4.5"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-emerald-800">Saved</p>
                        <p class="text-xs text-emerald-600 mt-0.5">Your changes are live on the website now.</p>
                    </div>
                </div>
            @endif

            @if ($items->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <p class="text-sm font-bold text-navy-950">Nothing here yet</p>
                    <p class="text-xs text-slate-500 mt-1">Use “Add New” to create the first page.</p>
                </div>
            @else
                <div class="rounded-2xl border border-slate-200 bg-white divide-y divide-slate-100">
                    @foreach ($items as $item)
                        <div class="flex items-center justify-between gap-4 px-5 py-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2.5">
                                    <p class="text-sm font-bold text-navy-950 truncate">{{ $item->name }}</p>
                                    @if ($item->published)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Live</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">Draft</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">/{{ $item->slug }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ $item->url() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-navy-950 hover:bg-slate-50 transition">
                                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                    <span class="hidden sm:inline">View</span>
                                </a>
                                <a href="{{ route($family . '.edit', $item) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-navy-950 hover:bg-slate-50 transition">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    <span class="hidden sm:inline">Edit</span>
                                </a>
                                <form action="{{ route($family . '.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this page? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-red-200 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span class="hidden sm:inline">Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
