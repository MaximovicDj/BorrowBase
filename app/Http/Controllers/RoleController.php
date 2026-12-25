<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use App\Models\Role;

class RoleController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Role::class);

        $query = Role::with('permissions')->searchByName($request->name);

        return Inertia::render('roles/Index', [
            'roles' => RoleResource::collection($query->get()),
            'name' => $request->name,
        ]);
    }

    public function create()
    {
        $this->authorize('create', Role::class);
        return Inertia::render('roles/Create');
    }

    public function store(StoreRoleRequest $request)
    {
        $this->authorize('create', Role::class);

        $role = Role::create($request->validated());
        $routeTo = $request->boolean('save_another') ? 'roles.create' : 'roles.edit';

        return to_route($routeTo, $routeTo === 'roles.edit' ? $role : [])
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $this->authorize('update', $role);

        return Inertia::render('roles/Edit', [
            'role' => new RoleResource($role->load('permissions')),
            'permissions' => Permission::all(),
        ]);
    }

    public function show(Role $role)
    {
        $this->authorize('view', $role);

        return Inertia::render('roles/Show', [
            'role' => new RoleResource($role->load('permissions'))
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $this->authorize('update', $role);

        DB::transaction(function () use ($request, $role) {
            $role->update($request->validated());
            $role->syncPermissions($request->permissions ?? []);
        });

        return to_route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        $this->authorize('delete', $role);

        $role->delete();
        return to_route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
