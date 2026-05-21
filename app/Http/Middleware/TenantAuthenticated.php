<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('tenant')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('tenant.login', ['tenantDomain' => $request->route('tenantDomain')]);
        }

        return $next($request);
    }
}
