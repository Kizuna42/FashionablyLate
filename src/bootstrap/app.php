<?php

use App\Http\Middleware\PrivatePages;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [PrivatePages::class]);
        $middleware->redirectUsersTo('/admin');
    })
    ->withExceptions()
    ->create();
