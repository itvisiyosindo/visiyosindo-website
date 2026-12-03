<?php

// Ensure adequate memory limit on shared hosting / cPanel environments
if (function_exists('ini_set')) {
    @ini_set('memory_limit', '256M');
}

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust proxy headers so request IP/device headers are accurate behind CDN/load balancers.
        $middleware->trustProxies(at: '*');

        // Consent and locale cookies are read/written directly by JavaScript and Google Translate
        $middleware->encryptCookies(except: [
            'cookies_accepted',
            'locale',
            'googtrans',
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\TrackPageView::class,
            \App\Http\Middleware\SetLocale::class,
        ]);

        // Register alias middleware for RBAC
        $middleware->alias([
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'role' => \App\Http\Middleware\CheckRole::class,
            'any-permission' => \App\Http\Middleware\CheckAnyPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $maxSize = ini_get('post_max_size') ?: '8M';
            $message = "Total ukuran file yang diupload melebihi batas server ({$maxSize}). Upload lebih sedikit foto sekaligus atau perkecil ukuran gambar.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 413);
            }

            return back()->with('error', $message);
        });
    })
    ->create()
    ->usePublicPath(realpath(__DIR__.'/../../'));
