<?php

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Minimal post payload for blog tests.
 */
function blogPostPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Test Article Title',
        'slug' => 'test-article-title',
        'excerpt' => 'A short summary of the test article.',
        'category' => 'Funding Basics',
        'read_time' => '5 min read',
        'body' => '<p>First paragraph.</p><h2>Section</h2><p>More <strong>content</strong>.</p>',
        'takeaways' => "First takeaway\nSecond takeaway",
        'seo_title' => 'Test Article Title | Trust Bridge Funding Blog',
        'seo_description' => 'A short summary of the test article.',
        'published' => 1,
    ], $overrides);
}

it('lists published posts on the blog index', function () {
    BlogPost::create(blogPostPayload(['slug' => 'visible-post', 'title' => 'Visible Post']));
    BlogPost::create(blogPostPayload(['slug' => 'hidden-post', 'title' => 'Hidden Post', 'published' => 0]));

    $this->get(route('frontend.blog.index'))
        ->assertOk()
        ->assertSee('Visible Post')
        ->assertDontSee('Hidden Post');
});

it('renders a published post at its slug url', function () {
    BlogPost::create(blogPostPayload());

    $this->get('/blog/test-article-title')
        ->assertOk()
        ->assertSee('Test Article Title')
        ->assertSee('First paragraph.', false);
});

it('404s for unpublished or unknown posts', function () {
    BlogPost::create(blogPostPayload(['published' => 0]));

    $this->get('/blog/test-article-title')->assertNotFound();
    $this->get('/blog/unknown-post')->assertNotFound();
});

it('redirects guests away from blog management', function () {
    $this->get(route('blog.index'))->assertRedirect(route('login'));
    $this->get(route('blog.create'))->assertRedirect(route('login'));
    $this->post(route('blog.store'), [])->assertRedirect(route('login'));
});

it('lets an admin create, update and delete posts', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('blog.store'), blogPostPayload());

    $post = BlogPost::where('slug', 'test-article-title')->firstOrFail();
    $response->assertRedirect(route('blog.edit', $post));

    $this->actingAs($user)
        ->put(route('blog.update', $post), blogPostPayload(['title' => 'Updated Title']))
        ->assertRedirect(route('blog.edit', $post));

    expect(BlogPost::find($post->id)->title)->toBe('Updated Title');

    $this->actingAs($user)
        ->delete(route('blog.destroy', $post))
        ->assertRedirect(route('blog.index'));

    $this->assertDatabaseMissing('blog_posts', ['slug' => 'test-article-title']);
});
