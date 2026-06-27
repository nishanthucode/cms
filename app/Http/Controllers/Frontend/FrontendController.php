<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use App\Models\HeroNavItem;
use App\Models\Service;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\BlogPost;
use App\Models\GalleryAlbum;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\Enquiry;
use App\Models\Testimonial;
use App\Models\Client;
use App\Models\Project;
use App\Models\AboutUs;
use App\Models\AboutTimeline;
use App\Models\ContactSetting;
use App\Models\SocialMediaSetting;
use App\Models\SeoSetting;
use App\Models\Logo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class FrontendController extends Controller
{
    private function defaultHeroNavItems(): Collection
    {
        return collect([
            ['label' => 'Services', 'url' => route('services'), 'icon_key' => 'services',   'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Products', 'url' => route('products'), 'icon_key' => 'products',   'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Blog',     'url' => route('blog.index'),'icon_key' => 'blog',       'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Career',   'url' => route('careers'),   'icon_key' => 'career',     'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Gallery',  'url' => route('gallery'),   'icon_key' => 'gallery',    'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Clients',  'url' => route('home') . '#clients-strip', 'icon_key' => 'clients', 'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Projects', 'url' => route('projects'),  'icon_key' => 'projects',   'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'Reviews',  'url' => route('home') . '#reviews-strip', 'icon_key' => 'reviews', 'icon_path' => null, 'open_in_new_tab' => false],
            ['label' => 'About Us', 'url' => route('about'),     'icon_key' => 'about',      'icon_path' => null, 'open_in_new_tab' => false],
        ])->map(fn (array $item) => (object) $item);
    }

    /* ── Shared data injected into every view ── */
    private function shared(?string $page = null, array $seoOverrides = []): array
    {
        $logo = Schema::hasTable('logos')
            ? Logo::where('is_active', true)->latest('updated_at')->latest('id')->first()
            : null;

        $seoSetting = ($page && Schema::hasTable('seo_settings'))
            ? SeoSetting::where('page', $page)->first()
            : null;

        $aboutUs = Schema::hasTable('about_us') ? AboutUs::first() : null;

        $fallbackSiteName = $logo && $logo->name ? $logo->name : config('app.name');
        $fallbackDescription = $aboutUs && $aboutUs->description ? Str::limit(trim(strip_tags((string) $aboutUs->description)), 160) : null;
        $fallbackImage = $logo && $logo->logo_path ? url(Storage::url($logo->logo_path)) : null;

        $metaTitle = $seoOverrides['meta_title'] ?? ($seoSetting->meta_title ?? null);
        $metaDescription = $seoOverrides['meta_description'] ?? ($seoSetting->meta_description ?? $fallbackDescription);
        $ogTitle = $seoOverrides['og_title'] ?? ($seoSetting->og_title ?? $metaTitle);
        $ogDescription = $seoOverrides['og_description'] ?? ($seoSetting->og_description ?? $metaDescription);
        $ogImage = $seoOverrides['og_image'] ?? (($seoSetting && $seoSetting->og_image) ? url(Storage::url($seoSetting->og_image)) : $fallbackImage);
        $seoUrl = $seoOverrides['url'] ?? url()->current();

        $heroNavItems = Schema::hasTable('hero_nav_items')
            ? HeroNavItem::where('is_active', true)
                ->orderBy('display_order')
                ->get(['label', 'url', 'icon_key', 'icon_path', 'open_in_new_tab'])
            : $this->defaultHeroNavItems();

        if ($heroNavItems->isEmpty()) {
            $heroNavItems = $this->defaultHeroNavItems();
        }

        return [
            'contact' => ContactSetting::first(),
            'social'  => SocialMediaSetting::first(),
            'siteLogo' => $logo,
            'siteName' => $fallbackSiteName,
            'footer'   => Schema::hasTable('footer_categories') ? \App\Models\FooterCategory::with(['links' => fn($q) => $q->where('is_active', true)->orderBy('display_order')])->where('is_active', true)->orderBy('display_order')->get() : collect(),
            'seo'      => $seoSetting ?? new SeoSetting(),
            'seoMetaTitle' => $metaTitle,
            'seoMetaDescription' => $metaDescription,
            'seoOgTitle' => $ogTitle,
            'seoOgDescription' => $ogDescription,
            'seoOgImage' => $ogImage,
            'seoUrl' => $seoUrl,
            'clients'  => Schema::hasTable('clients') ? Client::where('is_active', true)->orderBy('display_order')->get() : collect(),
            'heroNavItems' => $heroNavItems,
            'about'         => Schema::hasTable('about_us') ? AboutUs::first() : null,
            'heroNavIcons' => Schema::hasTable('hero_nav_items') ? HeroNavItem::iconSvgs() : [],
        ];
    }

    /* ── HOME ── */
    public function home()
    {
        return view('home.index', array_merge($this->shared('home'), [
            'sliders'      => HeroSlider::where('is_active', true)->orderBy('display_order')->get(),
            'services'     => Service::where('is_active', true)->orderBy('display_order')->take(12)->get(),
            'products'     => Product::where('is_active', true)->with('images', 'category')->take(3)->get(),
            'posts'        => BlogPost::where('is_published', true)->with('category')->latest('published_at')->take(3)->get(),
            'testimonials' => Testimonial::where('is_approved', true)->latest()->take(3)->get(),
            'clients'      => Client::where('is_active', true)->orderBy('display_order')->get(),
            'galleryImages'=> \App\Models\GalleryImage::latest()->take(12)->get(),
            'projects'     => Project::where('is_active', true)->with('images', 'category')->latest()->take(3)->get(),
            'totalProjects'=> Project::where('is_active', true)->count(),
            'totalClients' => Client::where('is_active', true)->count(),
            'totalServices'=> Service::where('is_active', true)->count(),
            'totalBlogs'   => BlogPost::where('is_published', true)->count(),
        ]));
    }

    /* ── ABOUT ── */
   public function about()
{
    return view('about.index', array_merge($this->shared('about'), [
        'about'        => AboutUs::first(),
        'timelines'    => AboutTimeline::orderBy('year')->get(),
        'testimonials' => Testimonial::where('is_approved', true)->latest()->take(3)->get(),
        'clients'      => Client::where('is_active', true)->orderBy('display_order')->get(),
        'totalProjects'=> Project::where('is_active', true)->count(),
        'totalClients' => Client::where('is_active', true)->count(),
        'totalServices'=> Service::where('is_active', true)->count(),
        'totalBlogs'   => BlogPost::where('is_published', true)->count(),
    ]));
}

    /* ── SERVICES ── */
    public function services()
    {
        return view('services.index', array_merge($this->shared('services'), [
            'services' => Service::where('is_active', true)->orderBy('display_order')->get(),
        ]));
    }

    /* ── PRODUCTS ── */
    public function products(Request $request)
    {
        $query = Product::where('is_active', true)->with('images', 'category');

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Search by name or description
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }

        return view('products.index', array_merge($this->shared('products'), [
            'products'   => $query->paginate(34),
            'categories' => ProductCategory::has('products')->get(),
        ]));
    }

    public function productShow(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->with('images', 'category')->firstOrFail();
        $productDescription = Str::limit(trim(strip_tags((string) $product->description)), 160);
        $productOgImage = $product->images->first()?->image_path
            ? url(Storage::url($product->images->first()->image_path))
            : null;

        return view('products.show', array_merge($this->shared('products', [
            'meta_title' => $product->name . ' | ' . config('app.name'),
            'meta_description' => $productDescription,
            'og_title' => $product->name,
            'og_description' => $productDescription,
            'og_image' => $productOgImage,
            'url' => route('products.show', $product->slug),
        ]), [
            'product'  => $product,
            'related'  => Product::where('is_active', true)
                            ->where('id', '!=', $product->id)
                            ->where('category_id', $product->category_id)
                            ->with('images')->take(3)->get(),
        ]));
    }

    /* ── BLOG ── */
    public function blog()
    {
        return view('blog.index', array_merge($this->shared('blog'), [
            'posts' => BlogPost::where('is_published', true)->with('category')->latest('published_at')->paginate(9),
        ]));
    }

    public function blogShow(string $slug)
    {
        $post = BlogPost::where('slug', $slug)->where('is_published', true)->with('category', 'tags')->firstOrFail();
        $postMetaTitle = $post->meta_title ?: $post->title;
        $postMetaDescription = $post->meta_description ?: Str::limit(trim(strip_tags((string) $post->body)), 160);
        $postOgImage = $post->featured_image ? url(Storage::url($post->featured_image)) : null;

        return view('blog.show', array_merge($this->shared('blog', [
            'meta_title' => $postMetaTitle,
            'meta_description' => $postMetaDescription,
            'og_title' => $postMetaTitle,
            'og_description' => $postMetaDescription,
            'og_image' => $postOgImage,
            'url' => route('blog.show', $post->slug),
        ]), [
            'post'   => $post,
            'recent' => BlogPost::where('is_published', true)->where('id', '!=', $post->id)->latest('published_at')->take(3)->get(),
        ]));
    }

    /* ── GALLERY ── */
    public function gallery()
    {
        return view('gallery.index', array_merge($this->shared('gallery'), [
            'albums' => GalleryAlbum::withCount('images')->get(),
        ]));
    }

    public function galleryShow(string $slug)
    {
        $album = GalleryAlbum::where('slug', $slug)->with('images')->firstOrFail();
        
        return view('gallery.show', array_merge($this->shared('gallery', [
            'meta_title' => $album->name . ' | Gallery',
            'url' => route('gallery.show', $album->slug),
        ]), [
            'album' => $album,
            'images' => $album->images,
        ]));
    }

    /* ── PROJECTS ── */
    public function projects()
    {
        return view('projects.index', array_merge($this->shared('projects'), [
            'projects' => \App\Models\Project::where('is_active', true)->with('images', 'category')->get(),
            'categories' => \App\Models\ProjectCategory::has('projects')->get(),
        ]));
    }

    /* ── CAREERS ── */
    public function careers()
    {
        return view('careers.index', array_merge($this->shared('careers'), [
            'jobs' => JobListing::where('is_active', true)->latest()->get(),
        ]));
    }

    public function applyJob(Request $request, JobListing $job)
    {
        $validated = $request->validate([
            'applicant_name'  => 'required|string|max:255',
            'applicant_email' => 'required|email',
            'applicant_phone' => 'nullable|digits:10',
            'cover_letter'    => 'nullable|string|max:500',
            'resume'          => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $data = [
            'applicant_name'  => $validated['applicant_name'],
            'email'           => $validated['applicant_email'],
            'phone'           => $validated['applicant_phone'] ?? null,
            'cover_letter'    => $validated['cover_letter'] ?? null,
            'job_listing_id'  => $job->id,
        ];

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        JobApplication::create($data);
        return back()->with('success', 'Application submitted successfully. We will be in touch!');
    }

    /* ── CONTACT ── */
    public function contact()
    {
        $viewData = array_merge($this->shared('contact'), [
            'services' => Service::where('is_active', true)->orderBy('display_order')->get(),
        ]);

        foreach (['contact.index', 'contact', 'Contact.index', 'Contact'] as $viewName) {
            if (View::exists($viewName)) {
                return view($viewName, $viewData);
            }
        }

        abort(500, 'Contact page view is missing. Expected contact.index, contact, Contact.index, or Contact.');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Ensure a valid user_id is assigned for guest submissions
        // The enquiries table has a NOT NULL foreign key constraint on user_id
        if (!auth()->check()) {
            $defaultOwner = \App\Models\User::where('role', 'super_admin')->first() 
                ?? \App\Models\User::first();
            $data['user_id'] = $defaultOwner ? $defaultOwner->id : 1;
        }

        Enquiry::create(array_merge($data, ['status' => 'new']));
        return redirect(url()->previous() . '#contact-form')->with('success', 'Thank you! Your message has been received. We\'ll get back to you shortly.');
    }
}