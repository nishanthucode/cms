<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;

class SitemapGenerator
{
    public static function generate(): int
    {
        $blogs = BlogPost::where('is_published', true)->get(['slug', 'updated_at']);
        $products = Product::where('is_active', true)->get(['slug', 'updated_at']);
        $services = Service::where('is_active', true)->get(['slug', 'updated_at']);
        $projects = Project::where('is_active', true)->get(['slug', 'updated_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        $count = 0;
        $staticUrls = [
            route('home'),
            route('about'),
            route('services'),
            route('products'),
            route('blog.index'),
            route('gallery'),
            route('projects'),
            route('careers'),
            route('contact'),
        ];

        foreach ($staticUrls as $url) {
            $xml .= self::buildUrlNode($url, now()->toAtomString(), 'weekly', '0.8');
            $count++;
        }

        foreach ($blogs as $post) {
            $xml .= self::buildUrlNode(route('blog.show', $post->slug), $post->updated_at->toAtomString(), 'monthly', '0.7');
            $count++;
        }

        foreach ($products as $product) {
            $xml .= self::buildUrlNode(route('products.show', $product->slug), $product->updated_at->toAtomString(), 'monthly', '0.7');
            $count++;
        }

        // Services currently have listing route only, so each service is anchored on the services page.
        foreach ($services as $service) {
            $xml .= self::buildUrlNode(route('services') . '#' . $service->slug, $service->updated_at->toAtomString(), 'monthly', '0.6');
            $count++;
        }

        // Projects currently have listing route only, so each project is anchored on the projects page.
        foreach ($projects as $project) {
            $xml .= self::buildUrlNode(route('projects') . '#' . $project->slug, $project->updated_at->toAtomString(), 'monthly', '0.6');
            $count++;
        }

        $xml .= '</urlset>';

        file_put_contents(public_path('sitemap.xml'), $xml);

        return $count;
    }

    private static function buildUrlNode(string $loc, ?string $lastMod = null, string $changeFreq = 'weekly', string $priority = '0.8'): string
    {
        $escapedLoc = htmlspecialchars($loc, ENT_XML1);
        $node = '  <url><loc>' . $escapedLoc . '</loc>';

        if ($lastMod) {
            $node .= '<lastmod>' . $lastMod . '</lastmod>';
        }

        $node .= '<changefreq>' . $changeFreq . '</changefreq><priority>' . $priority . '</priority></url>' . PHP_EOL;

        return $node;
    }
}
