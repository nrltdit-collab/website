<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <a href="{{ route('blog.index') }}" class="mt-0.5 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-navy-950 hover:bg-slate-50 transition shrink-0">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Blog Posts</span>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-royal-50 text-royal-600 flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $post->exists ? 'pencil' : 'plus' }}" class="w-4 h-4"></i>
                        </span>
                        <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight truncate">
                            {{ $post->exists ? 'Edit Post' : 'New Post' }}
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $post->exists ? 'Update the article content and publishing state.' : 'Write a new article for the blog.' }}
                    </p>
                </div>
            </div>
            <a href="{{ route('frontend.blog.index') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition shrink-0">
                <i data-lucide="external-link" class="w-4 h-4"></i>
                <span>View Blog</span>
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

            @if ($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-4">
                    <p class="text-sm font-bold text-red-800">Please fix the following:</p>
                    <ul class="mt-2 space-y-1 text-xs text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $post->exists ? route('blog.update', $post) : route('blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if ($post->exists)
                    @method('PUT')
                @endif

                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-xs font-bold text-slate-700 mb-1.5">Title <span class="text-royal-600">*</span></label>
                            <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" maxlength="200" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition" />
                        </div>

                        <div>
                            <label for="slug" class="block text-xs font-bold text-slate-700 mb-1.5">Slug <span class="text-royal-600">*</span></label>
                            <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="200" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition" />
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">URL is /blog/your-slug. Letters, numbers, and dashes only.</p>
                        </div>

                        <div>
                            <label for="category" class="block text-xs font-bold text-slate-700 mb-1.5">Category</label>
                            <input id="category" type="text" name="category" value="{{ old('category', $post->category) }}" maxlength="80"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition" />
                        </div>

                        <div>
                            <label for="read_time" class="block text-xs font-bold text-slate-700 mb-1.5">Read Time</label>
                            <input id="read_time" type="text" name="read_time" value="{{ old('read_time', $post->read_time) }}" maxlength="40"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition" />
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">Shown in the article meta, e.g. “5 min read”.</p>
                        </div>

                        <div>
                            <label for="image_file" class="block text-xs font-bold text-slate-700 mb-1.5">Hero Image</label>
                            @if ($post->imageUrl())
                                <div class="h-20 mb-3 flex items-center justify-center bg-slate-50 rounded-xl border border-slate-100 overflow-hidden px-3">
                                    <img src="{{ $post->imageUrl() }}" alt="Current hero image" class="max-h-14 max-w-full object-contain" />
                                </div>
                            @endif
                            <input id="image_file" type="file" name="image_file" accept="image/png,image/jpeg,image/webp"
                                class="block w-full text-[11px] text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-navy-950 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-white hover:file:bg-royal-600 cursor-pointer" />
                            @if ($post->image)
                                <label class="mt-2.5 flex items-center gap-2 text-[11px] font-semibold text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-royal-600 focus:ring-royal-500" />
                                    Remove current image
                                </label>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="excerpt" class="block text-xs font-bold text-slate-700 mb-1.5">Excerpt</label>
                            <textarea id="excerpt" name="excerpt" rows="3" maxlength="1000"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition"
                            >{{ old('excerpt', $post->excerpt) }}</textarea>
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">Short summary shown on the blog cards and under the article title.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8">
                    <label for="body" class="block text-xs font-bold text-slate-700 mb-1.5">Article Body <span class="text-royal-600">*</span></label>
                    <textarea id="body" name="body" rows="12" class="hugerte-field" data-hugerte-mode="full">{{ old('body', $post->body) }}</textarea>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="takeaways" class="block text-xs font-bold text-slate-700 mb-1.5">Key Takeaways</label>
                            <textarea id="takeaways" name="takeaways" rows="4" maxlength="3000"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition"
                            >{{ old('takeaways', $post->takeaways) }}</textarea>
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">One takeaway per line. Rendered in the highlighted box at the end of the article.</p>
                        </div>

                        <div>
                            <label for="seo_title" class="block text-xs font-bold text-slate-700 mb-1.5">SEO Title</label>
                            <input id="seo_title" type="text" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}" maxlength="200"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition" />
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">Falls back to the post title.</p>
                        </div>

                        <div>
                            <label for="seo_description" class="block text-xs font-bold text-slate-700 mb-1.5">SEO Description</label>
                            <input id="seo_description" type="text" name="seo_description" value="{{ old('seo_description', $post->seo_description) }}" maxlength="500"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-950 focus:border-royal-600 focus:outline-none transition" />
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed">Falls back to the excerpt.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="published" value="1" @checked(old('published', $post->published ?? true)) class="rounded border-slate-300 text-royal-600 focus:ring-royal-500" />
                                Published (visible on the blog)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Save Bar -->
                <div class="sticky bottom-4 z-10">
                    <div class="flex items-center justify-between gap-4 rounded-2xl bg-navy-950 text-white px-5 py-4 shadow-xl shadow-navy-950/20 border border-white/10">
                        <p class="text-xs text-slate-300 hidden sm:block">
                            <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1.5 -mt-0.5 text-blue-300"></i>
                            {{ $post->exists ? 'Changes go live as soon as you save.' : 'The post appears on /blog once saved as published.' }}
                        </p>
                        <button
                            type="submit"
                            class="ml-auto inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-500 text-white text-sm font-bold transition cursor-pointer"
                        >
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>{{ $post->exists ? 'Save Post' : 'Create Post' }}</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
    @vite(['resources/js/editor.js'])
</x-app-layout>
