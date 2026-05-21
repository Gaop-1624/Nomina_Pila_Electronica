<?php

namespace App\Tenant\Tasks;

use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Tasks\SwitchTenantTask;
use Spatie\Permission\PermissionRegistrar;

class ResetPermissionsTask implements SwitchTenantTask
{
    public function __construct(
        protected PermissionRegistrar $permissionRegistrar
    ) {}

    public function makeCurrent(IsTenant $tenant): void
    {
        $this->permissionRegistrar->forgetCachedPermissions();
    }

    public function forgetCurrent(): void
    {
        $this->permissionRegistrar->forgetCachedPermissions();
    }
}
