<?php

namespace App\Landlord\Actions;

use App\Landlord\Models\Domain;
use App\Landlord\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class CreateTenantAction
{
    public function execute(array $data): Tenant
    {
        $databaseName = 'tenant_'.Str::slug($data['slug'], '_');

        // 1. Crear registro tenant (landlord DB)
        $tenant = Tenant::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'domain' => $data['domain'],
            'database' => $databaseName,
            'plan_id' => $data['plan_id'] ?? null,
            'status' => 'active',
        ]);

        // 2. Crear base de datos del tenant
        DB::connection('landlord')->statement("CREATE DATABASE IF NOT EXISTS `{$databaseName}`");

        // 3. Crear domain (landlord DB)
        Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $data['domain'],
            'is_primary' => true,
        ]);

        // 4. Ejecutar dentro del contexto del tenant
        $tenant->execute(function () use ($tenant): void {
            // 4a. Correr migraciones en la BD del tenant
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--force' => true,
            ]);

            // 4b. Cambiar conexión default temporalmente para roles/usuarios
            $originalDefault = config('database.default');
            config(['database.default' => 'tenant']);
            app('db')->purge('tenant');

            try {
                // 5. Crear roles base
                $this->createBaseRoles();

                // 6. Crear usuario tenant_admin
                $this->createTenantAdmin($tenant);
            } finally {
                config(['database.default' => $originalDefault]);
            }
        });

        return $tenant;
    }

    protected function createBaseRoles(): void
    {
        $roles = ['tenant_admin', 'hr_manager', 'accountant', 'employee'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }
    }

    protected function createTenantAdmin(Tenant $tenant): void
    {
        $user = User::create([
            'name' => $tenant->name.' Admin',
            'email' => 'admin@'.$tenant->domain,
            'password' => Hash::make(Str::random(16)),
        ]);

        $user->assignRole('tenant_admin');
    }
}
