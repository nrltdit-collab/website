<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\FundingOption;
use App\Models\Industry;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Write public/sitemap.xml with every public page of the site';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Anchor every generated URL to APP_URL. Without this, running the
        // command while browsing on a local address writes a localhost
        // sitemap — which then ships to production. (The facade is called
        // fully-qualified: importing it would collide with Spatie's Url tag,
        // since PHP class names are case-insensitive.)
        \Illuminate\Support\Facades\URL::forceRootUrl(rtrim((string) config('app.url'), '/'));

        $sitemap = Sitemap::create();

        $sitemap->add(
            Url::create(route('frontend.home'))
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(1.0)
        );

        foreach (['frontend.about', 'frontend.contact', 'frontend.estimator', 'frontend.faq', 'frontend.offers'] as $name) {
            $sitemap->add(
                Url::create(route($name))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(0.5)
            );
        }

        foreach (['frontend.privacy', 'frontend.terms'] as $name) {
            $sitemap->add(Url::create(route($name))->setPriority(0.3));
        }

        $sitemap->add(
            Url::create(route('frontend.blog.index'))
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.7)
        );

        foreach (BlogPost::query()->where('published', true)->orderBy('id')->get() as $post) {
            $sitemap->add(
                Url::create($post->url())
                    ->setLastModificationDate($post->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.6)
            );
        }

        foreach (FundingOption::query()->published()->orderBy('id')->get() as $option) {
            $sitemap->add(
                Url::create($option->url())
                    ->setLastModificationDate($option->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.8)
            );
        }

        foreach (Industry::query()->published()->orderBy('id')->get() as $industry) {
            $sitemap->add(
                Url::create($industry->url())
                    ->setLastModificationDate($industry->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(0.7)
            );
        }

        $target = public_path('sitemap.xml');
        $sitemap->writeToFile($target);

        $this->info('Wrote ' . $target . ' with ' . count($sitemap->getTags()) . ' URLs.');

        return self::SUCCESS;
    }
}
