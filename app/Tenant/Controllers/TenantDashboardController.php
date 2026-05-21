<?php

namespace App\Tenant\Controllers;

use App\Tenant\Models\TenantUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Spatie\Multitenancy\Contracts\IsTenant;

class TenantDashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        /** @var TenantUser $user */
        $user = auth('tenant')->user();
        $tenant = app(IsTenant::class)::current();

        return response()->json([
            'tenant' => $tenant?->name,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name'),
            ],
        ]);
    }
}
