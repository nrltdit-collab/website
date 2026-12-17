<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <a href="{{ route('dashboard') }}" class="mt-0.5 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-navy-950 hover:bg-slate-50 transition shrink-0">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Dashboard</span>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-royal-50 text-royal-600 flex items-center justify-center shrink-0">
                            <i data-lucide="newspaper" class="w-4 h-4"></i>
                        </span>
                        <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight truncate">
                            Blog Posts
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Articles shown on /blog. Create, edit, publish, or hide posts.
                    </p>
                </div>
            </div>
            <a href="{{ route('blog.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-navy-950 text-white text-xs font-bold hover:bg-navy-800 transition shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>New Post</span>
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-4xl mx-auto space-y-6">

            @if (session('status') === 'blog-saved')
                <div class="flex items-start gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-4.5 h-4.5"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-emerald-800">Post saved</p>
                        <p class="text-xs text-emerald-600 mt-0.5">Your changes are live on the blog now.</p>
                    </div>
                </div>
            @endif

            @if (session('status') === 'blog-deleted')
                <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-200 px-5 py-4">
                    <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Post deleted</p>
                        <p class="text-xs text-slate-600 mt-0.5">The article has been removed from the blog.</p>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                @if ($posts->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm font-bold text-navy-950">No blog posts yet</p>
                        <p class="text-xs text-slate-500 mt-1">Create your first article to show it on the blog.</p>
                        <a href="{{ route('blog.create') }}" class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-bold transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>New Post</span>
                        </a>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($posts as $post)
                            <li class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 sm:px-6 py-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $post->published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $post->published ? 'Published' : 'Draft' }}
                                        </span>
                                        @if ($post->category)
                                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-royal-50 text-royal-600 font-bold">{{ $post->category }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-1.5 text-sm font-bold text-navy-950 truncate">{{ $post->title }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">/blog/{{ $post->slug }}</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a href="{{ route('frontend.blog.show', $post->slug) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-navy-950 hover:bg-slate-50 transition">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                        <span>View</span>
                                    </a>
                                    <a href="{{ route('blog.edit', $post) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-navy-950 hover:bg-slate-50 transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-red-200 bg-white text-xs font-bold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
