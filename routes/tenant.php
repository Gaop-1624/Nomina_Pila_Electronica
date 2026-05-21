<?php

use App\Landlord\Models\Tenant;
use App\Tenant\Controllers\Auth\TenantLoginController;
use App\Tenant\Controllers\TenantDashboardController;
use App\Tenant\Controllers\TenantUserController;
use Illuminate\Support\Facades\Route;
use Spatie\Multitenancy\Contracts\IsTenant;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Estas rutas solo son accesibles desde subdominios tenant.
| El patrón de dominio se construye dinámicamente desde APP_URL.
|
| Ejemplos locales:
|   acme.localhost  → tenant acme
|   tech.localhost  → tenant tech
|
| Middleware:
|   prevent-central-domains  → bloquea admin.localhost
|   tenant                   → aborta 404 si no hay tenant activo
|   tenant.auth              → requiere autenticación tenant
|   tenant.role:X            → requiere rol X
|
*/

$appHost = parse_url(config('app.url'), PHP_URL_HOST) ?? 'localhost';

Route::domain('{tenantDomain}.'.$appHost)
    ->middleware(['prevent-central-domains', 'tenant'])
    ->group(function (): void {

        // Rutas públicas del tenant
        Route::get('/', function () {
            /** @var Tenant $tenant */
            $tenant = app(IsTenant::class)::current();

            return response()->json([
                'status' => 'ok',
                'tenant' => $tenant->name,
                'domain' => $tenant->domain,
                'database' => $tenant->database,
            ]);
        })->name('tenant.home');

        // Autenticación
        Route::get('/login', [TenantLoginController::class, 'showLoginForm'])->name('tenant.login');
        Route::post('/login', [TenantLoginController::class, 'login'])->name('tenant.login.post');
        Route::post('/logout', [TenantLoginController::class, 'logout'])
            ->middleware('tenant.auth')
            ->name('tenant.logout');

        // Rutas protegidas
        Route::middleware('tenant.auth')->group(function (): void {
            Route::get('/dashboard', TenantDashboardController::class)->name('tenant.dashboard');

            // Gestión de usuarios (requiere permiso users.view)
            Route::prefix('users')->name('tenant.users.')->middleware('tenant.role:tenant_admin,hr_manager')->group(function (): void {
                Route::get('/', [TenantUserController::class, 'index'])->name('index');
                Route::post('/', [TenantUserController::class, 'store'])->name('store');
                Route::get('/{id}', [TenantUserController::class, 'show'])->name('show');
                Route::delete('/{id}', [TenantUserController::class, 'destroy'])
                    ->middleware('tenant.role:tenant_admin')
                    ->name('destroy');
            });
        });

    });
