<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The Application's global HTTP middleware stack.
     *
     * @var array
     */
    protected $middleware = [
       // \App\Http\Middleware\AddCors::class,           // <-- musi być PIERWSZY
        \App\Http\Middleware\TrustProxies::class,
        \Fruitcake\Cors\HandleCors::class,
        \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ];

    /**
     * The Application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [];

    /**
     * The Application's route middleware.
     *
     * @var array
     */
    protected $routeMiddleware = [];
}
