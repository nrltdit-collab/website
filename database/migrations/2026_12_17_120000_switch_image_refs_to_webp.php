<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Point stored image references at the smaller WebP copies of the site
     * photos. The original .jpg files stay in public/images so nothing breaks,
     * and this only rewrites values that still end in .jpg, which makes it safe
     * to run more than once.
     */
    public function up(): void
    {
        // Data-only migration: skip quietly when the content tables are not
        // there yet (fresh installs create them in the same batch).
        if (! Schema::hasTable('blog_posts')) {
            return;
        }

        DB::table('blog_posts')->orderBy('id')->chunkById(100, function ($posts) {
            foreach ($posts as $post) {
                $image = (string) $post->image;
                $updated = $this->toWebp($image);
                if ($updated !== $image) {
                    DB::table('blog_posts')->where('id', $post->id)->update(['image' => $updated]);
                }
            }
        });

        foreach (['funding_options', 'industries'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            DB::table($table)->orderBy('id')->chunkById(100, function ($rows) use ($table) {
                foreach ($rows as $row) {
                    $content = json_decode((string) $row->content, true) ?? [];
                    $this->walk($content);
                    DB::table($table)->where('id', $row->id)->update(['content' => json_encode($content)]);
                }
            });
        }
    }

    /**
     * Reverse the rewrite (the .jpg files are still present).
     */
    public function down(): void
    {
        if (! Schema::hasTable('blog_posts')) {
            return;
        }

        DB::table('blog_posts')->orderBy('id')->chunkById(100, function ($posts) {
            foreach ($posts as $post) {
                $image = (string) $post->image;
                if (str_ends_with($image, '.webp')) {
                    DB::table('blog_posts')->where('id', $post->id)->update(['image' => substr($image, 0, -5) . '.jpg']);
                }
            }
        });
    }

    private function toWebp(string $value): string
    {
        return str_ends_with($value, '.jpg') && str_contains($value, 'images/')
            ? substr($value, 0, -4) . '.webp'
            : $value;
    }

    private function walk(array &$values): void
    {
        foreach ($values as &$value) {
            if (is_array($value)) {
                $this->walk($value);
            } elseif (is_string($value)) {
                $value = $this->toWebp($value);
            }
        }
    }
};
