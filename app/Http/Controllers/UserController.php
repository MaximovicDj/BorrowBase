<?php

namespace App\Http\Controllers;

use App\Enum\RoleEnum;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class UserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $roles = Role::query()
            ->select(['id', 'name'])
            ->get();

        $query = User::with('roles')->latest()
            ->searchByName($request->name)
            ->searchByStatus($request->status)
            ->searchByRole($request->roleSearch);

        $perPage = $request->perPage ?? 5;

        return Inertia::render('users/Index', [
            'users' => UserResource::collection($query->paginate($perPage)),
            'status' => $request->status,
            'name' => $request->name,
            'roles' => $roles,
            'role' => $request->roleSearch,
            'perPage' => $request->query('perPage'),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $this->authorize('view', $user);

        return Inertia::render('users/Show', [
            'user' => new UserResource($user->load('roles.permissions')),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return Inertia::render('users/Edit', [
            'user' => new UserResource($user->load('roles')),
            'roles' => RoleResource::collection(Role::all()),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        DB::transaction(function () use ($request, $user) {
            $user->update($request->validated());
            $user->syncRoles($request->role ?? []);
        });

        return to_route('users.index')
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();
        return to_route('users.index')
            ->with('success', 'User deleted successfully');
    }

    public function toggleStatus(User $user)
    {
        $this->authorize('toggleStatus', $user);

        $user->status = ! $user->status;
        $user->update();
    }
}
