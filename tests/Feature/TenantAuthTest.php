<?php

use App\Http\Middleware\InitializeTenantByDomain;
use App\Http\Middleware\PreventAccessFromCentralDomains;
use App\Tenant\Models\TenantUser;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

/*
 * Configura la conexión 'tenant' apuntando a la DB de tests del tenant
 * y ejecuta las migraciones del tenant una sola vez por sesión de test.
 */
beforeEach(function (): void {
    $tenantDb = env('DB_TENANT_DATABASE', 'nomina_pila_test_tenant');

    config([
        'database.connections.tenant.database' => $tenantDb,
    ]);
    app('db')->purge('tenant');

    // Fresh migration para garantizar un schema limpio en cada test
    Artisan::call('migrate:fresh', [
        '--database' => 'tenant',
        '--path' => 'database/migrations/tenant',
        '--force' => true,
    ]);
});

// Los tests de rutas bypassean tenant/prevent-central-domains ya que esos
// middlewares son propios de la detección de multitenancy, no del auth.
$skipTenantMiddleware = [InitializeTenantByDomain::class, PreventAccessFromCentralDomains::class];

it('muestra el formulario de login del tenant', function () use ($skipTenantMiddleware): void {
    $response = $this
        ->withoutMiddleware($skipTenantMiddleware)
        ->get(route('tenant.login', ['tenantDomain' => 'test']));

    $response->assertStatus(200);
    $response->assertJson(['message' => 'Tenant login endpoint.']);
});

it('rechaza credenciales inválidas', function () use ($skipTenantMiddleware): void {
    $response = $this
        ->withoutMiddleware($skipTenantMiddleware)
        ->withHeaders(['Accept' => 'application/json'])
        ->post(route('tenant.login.post', ['tenantDomain' => 'test']), [
            'email' => 'noexiste@example.com',
            'password' => 'wrong',
        ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['email']);
});

it('autentica un usuario válido del tenant', function () use ($skipTenantMiddleware): void {
    $user = TenantUser::create([
        'name' => 'Admin Test',
        'email' => 'admin@test.com',
        'password' => Hash::make('password'),
        'role' => 'tenant_admin',
    ]);

    $response = $this
        ->withoutMiddleware($skipTenantMiddleware)
        ->post(route('tenant.login.post', ['tenantDomain' => 'test']), [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

    $response->assertStatus(200);
    $response->assertJsonPath('user.email', 'admin@test.com');
});

it('bloquea el dashboard sin autenticación', function () use ($skipTenantMiddleware): void {
    $response = $this
        ->withoutMiddleware($skipTenantMiddleware)
        ->get(route('tenant.dashboard', ['tenantDomain' => 'test']));

    $response->assertStatus(302);
});

it('permite acceder al dashboard con sesión activa', function () use ($skipTenantMiddleware): void {
    $user = TenantUser::create([
        'name' => 'Admin Test',
        'email' => 'dashboard@test.com',
        'password' => Hash::make('password'),
        'role' => 'tenant_admin',
    ]);

    $response = $this
        ->withoutMiddleware($skipTenantMiddleware)
        ->actingAs($user, 'tenant')
        ->get(route('tenant.dashboard', ['tenantDomain' => 'test']));

    $response->assertStatus(200);
    $response->assertJsonPath('user.email', 'dashboard@test.com');
});

it('cierra la sesión del tenant', function () use ($skipTenantMiddleware): void {
    $user = TenantUser::create([
        'name' => 'Admin Test',
        'email' => 'logout@test.com',
        'password' => Hash::make('password'),
        'role' => 'tenant_admin',
    ]);

    $this->actingAs($user, 'tenant');

    $response = $this
        ->withoutMiddleware($skipTenantMiddleware)
        ->post(route('tenant.logout', ['tenantDomain' => 'test']));

    $response->assertStatus(200);
    $response->assertJson(['message' => 'Sesión cerrada correctamente.']);

    $this->assertGuest('tenant');
});
