<?php

namespace App\Landlord\Controllers;

use App\Landlord\Actions\CreateTenantAction;
use App\Landlord\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LandlordController extends Controller
{
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'tenants_count' => Tenant::count(),
        ]);
    }

    public function tenantsIndex(): JsonResponse
    {
        $tenants = Tenant::with('plan')->get();

        return response()->json($tenants);
    }

    public function tenantsCreate(Request $request, CreateTenantAction $action): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'unique:tenants,slug'],
            'domain' => ['required', 'string', 'max:255', 'unique:tenants,domain'],
            'plan_id' => ['nullable', 'integer', 'exists:planes,id'],
        ]);

        $tenant = $action->execute($validated);

        return response()->json($tenant, 201);
    }
}
