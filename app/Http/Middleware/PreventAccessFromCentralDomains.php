<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventAccessFromCentralDomains
{
    /**
     * Dominios centrales (landlord) que no pueden acceder a rutas tenant.
     *
     * @var array<int, string>
     */
    protected array $centralDomains = [
        'admin.localhost',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->getHost(), $this->centralDomains, strict: true)) {
            abort(Response::HTTP_FORBIDDEN, 'Central domain cannot access tenant routes.');
        }

        return $next($request);
    }
}
