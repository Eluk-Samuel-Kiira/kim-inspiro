<?php

namespace App\Helpers;

use App\Models\BlogPost;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapHelper
{
    public static function generate()
    {
        $sitemap = Sitemap::create();

        // 1. Add static pages (your landing page, contact, etc.)
        $sitemap->add(Url::create('/')->setPriority(1.0));
        // Add other static pages if you have them, e.g.:
        // $sitemap->add(Url::create('/about')->setPriority(0.8));

        // 2. Add all published blog posts
        $posts = BlogPost::where('is_published', true)
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->get();

        foreach ($posts as $post) {
            $sitemap->add(
                Url::create("/blog/{$post->slug}")
                    ->setLastModificationDate($post->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.8)
            );
        }

        // 3. Write directly to public/sitemap.xml
        $sitemap->writeToFile(public_path('sitemap.xml'));
    }
}