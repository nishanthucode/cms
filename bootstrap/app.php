<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\AdminRole::class,
            'active' => \App\Http\Middleware\AdminIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, \Illuminate\Http\Request $request) {
            return back()->with('error', 'The uploaded files are too large (exceeds PHP max post size limit). Please upload fewer images at once or reduce their size.');
        });
    })->create();

/*
|--------------------------------------------------------------------------
| Final Path Override for Hostinger
|--------------------------------------------------------------------------
*/
$publicPath = is_dir(dirname(__DIR__, 2).'/public_html') 
    ? dirname(__DIR__, 2).'/public_html' 
    : base_path('public');

$app->usePublicPath($publicPath);

return $app;
