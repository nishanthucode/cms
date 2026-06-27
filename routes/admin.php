<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\HeroNavItemController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;

Route::get('/pending', function () {
    return view('admin.pending');
})->middleware(['auth'])->name('admin.pending');

Route::middleware(['auth', 'verified', 'active'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Profile Management ────────────────────
    Route::get('profile',          [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('about', [AboutController::class, 'index'])->name('about.index');
    Route::put('about', [AboutController::class, 'update'])->name('about.update');
    Route::post('about/timeline', [AboutController::class, 'storeTimeline'])->name('about.timeline.store');
    Route::delete('about/timeline/{timeline}', [AboutController::class, 'destroyTimeline'])->name('about.timeline.destroy');

    Route::get('footer',                    [FooterController::class, 'index'])->name('footer.index');
    Route::post('footer/description',       [FooterController::class, 'updateDescription'])->name('footer.description.update');
    Route::post('footer/category',          [FooterController::class, 'storeCategory'])->name('footer.category.store');
    Route::put('footer/category/{category}', [FooterController::class, 'updateCategory'])->name('footer.category.update');
    Route::delete('footer/category/{category}', [FooterController::class, 'destroyCategory'])->name('footer.category.destroy');
    Route::post('footer/link',              [FooterController::class, 'storeLink'])->name('footer.link.store');
    Route::put('footer/link/{link}',        [FooterController::class, 'updateLink'])->name('footer.link.update');
    Route::delete('footer/link/{link}',     [FooterController::class, 'destroyLink'])->name('footer.link.destroy');

    Route::resource('sliders',      SliderController::class);
    Route::patch('sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('sliders.toggle');
    Route::resource('hero-nav-items', HeroNavItemController::class);
    Route::resource('logos',        LogoController::class);
    Route::resource('services',     ServiceController::class);
    Route::resource('products',     ProductController::class);
    Route::post('products/category/store', [ProductController::class, 'storeCategory'])->name('products.category.store');
    Route::patch('products/category/{category}', [ProductController::class, 'updateCategory'])->name('products.category.update');
    Route::delete('products/category/{category}', [ProductController::class, 'destroyCategory'])->name('products.category.destroy');
    Route::get('products/categories/list', [ProductController::class, 'getCategories'])->name('products.categories.list');
    Route::resource('blog',         BlogController::class);
    Route::resource('clients',      ClientController::class);
    Route::resource('projects',     ProjectController::class);
    Route::post('projects/category/store', [ProjectController::class, 'storeCategory'])->name('projects.category.store');
    Route::patch('projects/category/{category}', [ProjectController::class, 'updateCategory'])->name('projects.category.update');
    Route::delete('projects/category/{category}', [ProjectController::class, 'destroyCategory'])->name('projects.category.destroy');
    Route::get('projects/categories/list', [ProjectController::class, 'getCategories'])->name('projects.categories.list');
    Route::delete('projects/images/{image}', [ProjectController::class, 'destroyImage'])->name('projects.images.destroy');
    Route::resource('testimonials', TestimonialController::class);
    Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleApproval'])->name('testimonials.toggle');

    Route::resource('careers', CareerController::class);
    Route::get('careers/{career}/applications', [CareerController::class, 'applications'])->name('careers.applications');
    Route::patch('applications/{application}/status', [CareerController::class, 'updateApplicationStatus'])->name('applications.status');
    Route::delete('applications/{application}', [CareerController::class, 'destroyApplication'])->name('careers.application.destroy');

    Route::get('enquiries',                    [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/export',             [EnquiryController::class, 'export'])->name('enquiries.export');
    Route::get('enquiries/{enquiry}',          [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');

    Route::get('gallery',                    [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('gallery/create',             [GalleryController::class, 'create'])->name('gallery.create');
    Route::post('gallery',                   [GalleryController::class, 'store'])->name('gallery.store');
    Route::get('gallery/{gallery}',          [GalleryController::class, 'show'])->name('gallery.show');
    Route::post('gallery/{gallery}/images',  [GalleryController::class, 'addImages'])->name('gallery.images.add');
    Route::delete('gallery/{gallery}',       [GalleryController::class, 'destroyAlbum'])->name('gallery.destroy');
    Route::delete('gallery/images/{image}',  [GalleryController::class, 'destroyImage'])->name('gallery.images.destroy');

    Route::get('settings/contact',  [SettingsController::class, 'contact'])->name('settings.contact');
    Route::post('settings/contact', [SettingsController::class, 'updateContact'])->name('settings.contact.update');
    Route::get('settings/social',   [SettingsController::class, 'social'])->name('settings.social');
    Route::post('settings/social',  [SettingsController::class, 'updateSocial'])->name('settings.social.update');

    // ── SEO ───────────────────────────────────
    Route::get('seo',                      [SeoController::class, 'index'])->name('seo.index');
    Route::put('seo/{page}',               [SeoController::class, 'update'])->name('seo.update');
    Route::get('seo/sitemap',              [SeoController::class, 'sitemap'])->name('seo.sitemap');
    Route::post('seo/sitemap/generate',    [SeoController::class, 'generateSitemap'])->name('seo.generate-sitemap');
    Route::get('seo/robots',               [SeoController::class, 'robotsTxt'])->name('seo.robots');
    Route::put('seo/robots',               [SeoController::class, 'updateRobots'])->name('seo.robots.update');

    // ── Backup ────────────────────────────────
    Route::get('backup',                   [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup',                  [BackupController::class, 'create'])->name('backup.create');
    Route::get('backup/download/{file}',   [BackupController::class, 'download'])->name('backup.download');
    Route::delete('backup/{file}',         [BackupController::class, 'destroy'])->name('backup.destroy');

    // ── User Management ──────────────────────
    Route::middleware(['can:super-admin'])->group(function () {
        Route::get('users',                [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::patch('users/{user}/role',   [UserController::class, 'updateRole'])->name('users.role');
        Route::patch('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('users/{user}',       [UserController::class, 'destroy'])->name('users.destroy');
    });
});
