<?php

namespace App\Tenant\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class TenantPermission extends SpatiePermission
{
    protected $connection = 'tenant';
}
