<?php

namespace App\Tenant\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class TenantRole extends SpatieRole
{
    protected $connection = 'tenant';
}
