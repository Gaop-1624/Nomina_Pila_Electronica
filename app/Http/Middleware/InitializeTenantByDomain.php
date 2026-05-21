<?php

namespace App\Http\Middleware;

use App\Landlord\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Contracts\IsTenant;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenantByDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Tenant|null $tenant */
        $tenant = app(IsTenant::class)::current();

        if (! $tenant) {
            abort(Response::HTTP_NOT_FOUND, 'Tenant not found for this domain.');
        }

        return $next($request);
    }
}
