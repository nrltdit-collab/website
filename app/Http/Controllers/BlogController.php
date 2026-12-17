<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Blog index: every published post in display order.
     */
    public function index(): View
    {
        return view('frontend.blog.index', [
            'posts' => BlogPost::query()->where('published', true)->orderBy('id')->get(),
        ]);
    }

    /**
     * Single blog post page.
     */
    public function show(string $slug): View
    {
        $post = BlogPost::query()
            ->where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        return view('frontend.blog.show', [
            'post' => $post,
        ]);
    }
}
