<?php

namespace App\Tenant\Controllers;

use App\Tenant\Models\TenantUser;
use App\Tenant\Requests\StoreTenantUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class TenantUserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = TenantUser::with('roles')->get()->map(fn (TenantUser $user) => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
        ]);

        return response()->json(['users' => $users]);
    }

    public function store(StoreTenantUserRequest $request): JsonResponse
    {
        $user = TenantUser::create([
            'name' => $request->string('name'),
            'email' => $request->string('email'),
            'password' => $request->string('password'),
            'role' => $request->string('role'),
        ]);

        $user->assignRole($request->string('role'));

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
            ],
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = TenantUser::with('roles')->findOrFail($id);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $currentUser = auth('tenant')->user();

        if ((int) $currentUser->id === $id) {
            return response()->json(['message' => 'No puedes eliminar tu propio usuario.'], 422);
        }

        TenantUser::findOrFail($id)->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente.']);
    }
}
