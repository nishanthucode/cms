<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use App\Models\BlogPost;
use App\Models\Service;
use App\Models\Product;
use App\Models\Project;
use App\Support\SitemapGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeoController extends Controller
{
    private array $pages = [
        'home', 'about', 'services', 'products', 'blog', 'gallery', 'projects', 'careers', 'contact'
    ];

    /* ── INDEX ── */
    public function index()
    {
        $settings = SeoSetting::all()->keyBy('page');
        $pages    = $this->pages;
        return view('admin.seo.index', compact('settings', 'pages'));
    }

    /* ── UPDATE PAGE SEO ── */
    public function update(Request $request, string $page)
    {
        $data = $request->validate([
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'og_title'         => 'nullable|string|max:255',
            'og_description'   => 'nullable|string|max:500',
            'og_image'         => 'nullable|image|max:2048',
            'slug'             => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('og_image')) {
            $existing = SeoSetting::where('page', $page)->first();
            if ($existing?->og_image) Storage::disk('public')->delete($existing->og_image);
            $data['og_image'] = $request->file('og_image')->store('seo', 'public');
        }

        SeoSetting::updateOrCreate(['page' => $page], $data);
        SitemapGenerator::generate();
        return back()->with('success', ucfirst($page) . ' SEO settings saved successfully.');
    }

    /* ── SITEMAP VIEW ── */
    public function sitemap()
    {
        $staticPages = [
            ['url' => route('home'),    'priority' => '1.0', 'changefreq' => 'weekly'],
            ['url' => url('/about'),    'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/services'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => url('/products'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => url('/blog'),     'priority' => '0.8', 'changefreq' => 'daily'],
            ['url' => url('/gallery'),  'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => url('/projects'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/careers'),  'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => url('/contact'),  'priority' => '0.6', 'changefreq' => 'yearly'],
        ];

        $blogs    = BlogPost::where('is_published', true)->latest('published_at')->get(['slug','updated_at']);
        $products = Product::where('is_active', true)->get(['slug','updated_at']);
        $services = Service::where('is_active', true)->get(['slug','updated_at']);
        $projects = Project::where('is_active', true)->get(['slug','updated_at']);

        return view('admin.seo.sitemap', compact('staticPages','blogs','products','services','projects'));
    }

    /* ── GENERATE SITEMAP.XML ── */
    public function generateSitemap()
    {
        $totalUrls = SitemapGenerator::generate();

        return back()->with('success', 'sitemap.xml generated successfully. Total URLs: ' . $totalUrls);
    }

    /* ── ROBOTS.TXT ── */
    public function robotsTxt()
    {
        $path    = public_path('robots.txt');
        $default = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\n\nSitemap: " . url('/sitemap.xml');
        $content = file_exists($path) ? file_get_contents($path) : $default;
        return view('admin.seo.robots', compact('content'));
    }

    public function updateRobots(Request $request)
    {
        $request->validate(['content' => 'required|string']);
        file_put_contents(public_path('robots.txt'), $request->content);
        return back()->with('success', 'robots.txt updated successfully.');
    }
}
