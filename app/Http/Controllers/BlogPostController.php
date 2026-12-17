<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    /**
     * List every blog post.
     */
    public function index(): View
    {
        return view('dashboard.blog.index', [
            'posts' => BlogPost::query()->orderBy('id')->get(),
        ]);
    }

    /**
     * Blank create form.
     */
    public function create(): View
    {
        return view('dashboard.blog.form', [
            'post' => new BlogPost,
        ]);
    }

    /**
     * Persist a new post.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);

        $post = BlogPost::create($this->prepareAttributes($request, $data));

        return redirect()->route('blog.edit', $post)->with('status', 'blog-saved');
    }

    /**
     * Edit form for one post.
     */
    public function edit(BlogPost $blogPost): View
    {
        return view('dashboard.blog.form', [
            'post' => $blogPost,
        ]);
    }

    /**
     * Persist changes to a post.
     */
    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $data = $this->validatePost($request, $blogPost);

        $blogPost->update($this->prepareAttributes($request, $data, $blogPost));

        return redirect()->route('blog.edit', $blogPost)->with('status', 'blog-saved');
    }

    /**
     * Delete a post and its uploaded image.
     */
    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        if (is_string($blogPost->image) && str_starts_with($blogPost->image, 'blog/')) {
            Storage::disk('public')->delete($blogPost->image);
        }

        $blogPost->delete();

        return redirect()->route('blog.index')->with('status', 'blog-deleted');
    }

    /**
     * Shared validation rules for store/update.
     *
     * @return array<string, mixed>
     */
    protected function validatePost(Request $request, ?BlogPost $post = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:200',
                'alpha_dash',
                Rule::unique('blog_posts', 'slug')->ignore($post?->id),
            ],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:80'],
            'read_time' => ['nullable', 'string', 'max:40'],
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
            'body' => ['required', 'string', 'max:100000'],
            'takeaways' => ['nullable', 'string', 'max:3000'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'published' => ['sometimes', 'boolean'],
        ]);
    }

    /**
     * Normalize validated input into post attributes.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareAttributes(Request $request, array $data, ?BlogPost $post = null): array
    {
        $image = $post?->image;

        if (filled($data['remove_image'] ?? null)) {
            if (is_string($image) && str_starts_with($image, 'blog/')) {
                Storage::disk('public')->delete($image);
            }

            $image = null;
        }

        $file = $request->file('image_file');

        if ($file !== null && $file->isValid()) {
            if (is_string($image) && str_starts_with($image, 'blog/')) {
                Storage::disk('public')->delete($image);
            }

            $image = $file->store('blog', 'public');
        }

        return [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? null,
            'category' => $data['category'] ?? null,
            'read_time' => $data['read_time'] ?? null,
            'image' => $image,
            'body' => Setting::sanitizeHtml($data['body'], '', true),
            'takeaways' => $data['takeaways'] ?? null,
            'seo_title' => $data['seo_title'] ?? null,
            'seo_description' => $data['seo_description'] ?? null,
            'published' => (bool) ($data['published'] ?? false),
        ];
    }
}
