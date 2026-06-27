<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/frontend.php';
require __DIR__.'/admin.php';

Route::get('/clear-cache', function() {
    try {
        // 1. Clear caches
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        $output = "Caches cleared. ";

        // 2. Handle Storage Link for Hostinger (public_html is a sibling)
        $public_html_path = is_dir(dirname(__DIR__, 2).'/public_html') ? dirname(__DIR__, 2).'/public_html' : base_path('public');
        $publicStoragePath = $public_html_path . '/storage';
        $targetStoragePath = storage_path('app/public');
        
        // Remove existing link/folder
        if (file_exists($publicStoragePath) || is_link($publicStoragePath)) {
            if (PHP_OS === 'WINNT') {
                shell_exec("rd /s /q \"$publicStoragePath\"");
            } else {
                shell_exec("rm -rf \"$publicStoragePath\"");
            }
        }

        // Create the symbolic link manually
        if (PHP_OS !== 'WINNT') {
            // This is the command specifically for Linux servers like Hostinger
            shell_exec("ln -s $targetStoragePath $publicStoragePath");
            $output .= "Symlink created via Linux command. ";
        } else {
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            $output .= "Symlink created via Artisan. ";
        }

        return $output . " SUCCESS: Please check your images now.";

    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});