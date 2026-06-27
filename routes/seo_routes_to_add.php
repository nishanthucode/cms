<?php
// ─────────────────────────────────────────────
// ADD THESE ROUTES inside your admin.php
// inside the Route::middleware(['auth','verified'])
// group, alongside your other routes
// ─────────────────────────────────────────────

use App\Http\Controllers\Admin\SeoController;

// SEO Management
Route::get ('seo',                  [SeoController::class, 'index'])          ->name('seo.index');
Route::put ('seo/{page}',           [SeoController::class, 'update'])         ->name('seo.update');
Route::get ('seo/sitemap',          [SeoController::class, 'sitemap'])        ->name('seo.sitemap');
Route::post('seo/sitemap/generate', [SeoController::class, 'generateSitemap'])->name('seo.sitemap.generate');
Route::get ('seo/robots',           [SeoController::class, 'robotsTxt'])      ->name('seo.robots');
Route::put ('seo/robots',           [SeoController::class, 'updateRobots'])   ->name('seo.robots.update');
