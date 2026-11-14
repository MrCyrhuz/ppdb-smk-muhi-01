<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware pembatas panel admin
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureIsAdmin::class,
        ]);

        // Percayai proxy platform (Railway/Render/Cloudflare).
        //
        // Tanpa ini, Laravel tidak melihat header X-Forwarded-Proto dan
        // mengira situs berjalan di http:// walau pengunjung memakai https://.
        // Akibatnya URL form/aset dibuat dengan http:// — dan browser MEMBLOKIR
        // pengiriman form dari halaman https:// ke http://, sehingga login
        // gagal dengan 419 "Page Expired".
        //
        // TRUSTED_PROXIES=* aman di sini: kontainer hanya dapat dijangkau
        // melalui proxy platform, tidak langsung dari internet.
        $middleware->trustProxies(
            at: env('TRUSTED_PROXIES') === '*' ? '*' : env('TRUSTED_PROXIES', ['127.0.0.1']),
            headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PREFIX,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
