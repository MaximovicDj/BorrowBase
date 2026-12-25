<?php

namespace App\Http\Controllers;

use App\Http\Requests\Role\IndexRoleRequest;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly RoleService $roleService) {}

    public function index(IndexRoleRequest $request): Response
    {
        $query = Role::with('permissions')->searchByName($request->validated('name'));

        return Inertia::render('roles/Index', [
            'roles' => RoleResource::collection($query->get()),
            'name' => $request->validated('name'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Role::class);

        return Inertia::render('roles/Create');
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = $this->roleService->create($request->validated());
        $routeTo = $request->boolean('save_another') ? 'roles.create' : 'roles.edit';

        return to_route($routeTo, $routeTo === 'roles.edit' ? $role : [])
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role): Response
    {
        $this->authorize('update', $role);

        return Inertia::render('roles/Edit', [
            'role' => new RoleResource($role->load('permissions')),
            'permissions' => Permission::all(),
        ]);
    }

    public function show(Role $role): Response
    {
        $this->authorize('view', $role);

        return Inertia::render('roles/Show', [
            'role' => new RoleResource($role->load('permissions')),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->update($role, $request->validated());

        return to_route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->authorize('delete', $role);

        $this->roleService->delete($role);

        return to_route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
