<?php

namespace App\Tenant\Actions;

use App\Tenant\Models\TenantPermission;
use App\Tenant\Models\TenantRole;
use App\Tenant\Models\TenantUser;
use Illuminate\Support\Facades\Hash;

class TenantSeederAction
{
    /**
     * Crea roles base, permisos y usuario administrador en el tenant activo.
     *
     * @param  array{name: string, email: string, password: string}  $adminData
     */
    public function execute(array $adminData): TenantUser
    {
        $this->createPermissions();
        $roles = $this->createRoles();
        $admin = $this->createAdminUser($adminData, $roles['tenant_admin']);

        return $admin;
    }

    /**
     * @return array<string, TenantRole>
     */
    public function createRoles(): array
    {
        $definitions = [
            'tenant_admin' => [
                'users.view', 'users.create', 'users.edit', 'users.delete',
                'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
                'settings.manage',
            ],
            'hr_manager' => [
                'users.view',
            ],
            'accountant' => [
                'users.view',
            ],
            'employee' => [],
        ];

        $roles = [];

        foreach ($definitions as $name => $permissions) {
            /** @var TenantRole $role */
            $role = TenantRole::firstOrCreate(
                ['name' => $name, 'guard_name' => 'tenant']
            );

            if (count($permissions) > 0) {
                $role->syncPermissions($permissions);
            }

            $roles[$name] = $role;
        }

        return $roles;
    }

    private function createPermissions(): void
    {
        $permissions = [
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            TenantPermission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'tenant']
            );
        }
    }

    /**
     * @param  array{name: string, email: string, password: string}  $adminData
     */
    private function createAdminUser(array $adminData, TenantRole $adminRole): TenantUser
    {
        /** @var TenantUser $user */
        $user = TenantUser::firstOrCreate(
            ['email' => $adminData['email']],
            [
                'name' => $adminData['name'],
                'password' => Hash::make($adminData['password']),
                'role' => 'tenant_admin',
            ]
        );

        $user->syncRoles([$adminRole]);

        return $user;
    }
}
