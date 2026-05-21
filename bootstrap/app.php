<?php

use App\Http\Middleware\InitializeTenantByDomain;
use App\Http\Middleware\PreventAccessFromCentralDomains;
use App\Http\Middleware\TenantAuthenticated;
use App\Http\Middleware\TenantHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('web')
                ->group(base_path('routes/landlord.php'));

            Route::middleware('web')
                ->group(base_path('routes/tenant.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'tenant' => InitializeTenantByDomain::class,
            'prevent-central-domains' => PreventAccessFromCentralDomains::class,
            'tenant.auth' => TenantAuthenticated::class,
            'tenant.role' => TenantHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
