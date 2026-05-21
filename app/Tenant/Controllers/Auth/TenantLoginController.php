<?php

namespace App\Tenant\Controllers\Auth;

use App\Tenant\Requests\TenantLoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Spatie\Multitenancy\Contracts\IsTenant;

class TenantLoginController extends Controller
{
    public function showLoginForm(): JsonResponse
    {
        return response()->json([
            'message' => 'Tenant login endpoint.',
            'tenant' => IsTenant::class,
        ]);
    }

    public function login(TenantLoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::guard('tenant')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::guard('tenant')->user();

        return response()->json([
            'message' => 'Login exitoso.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('tenant')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
