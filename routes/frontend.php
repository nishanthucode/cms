<?php

use App\Http\Controllers\Frontend\FrontendController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────
// PUBLIC FRONTEND ROUTES
// ─────────────────────────────────────────────────────

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');   // ← NEW
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/products', [FrontendController::class, 'products'])->name('products');
Route::get('/products/{slug}', [FrontendController::class, 'productShow'])->name('products.show');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [FrontendController::class, 'blogShow'])->name('blog.show');
Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
Route::get('/gallery/{slug}', [FrontendController::class, 'galleryShow'])->name('gallery.show');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects');
Route::get('/careers', [FrontendController::class, 'careers'])->name('careers');
Route::post('/careers/{job}/apply', [FrontendController::class, 'applyJob'])->name('careers.apply');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('contact.submit');
