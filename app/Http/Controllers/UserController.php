<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\IndexUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly UserService $userService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(IndexUserRequest $request): Response
    {
        $roles = Role::query()
            ->select(['id', 'name'])
            ->get();

        $query = User::with('roles')->latest()->orderByDesc('id')
            ->searchByName($request->validated('name'))
            ->searchByStatus($request->validated('status'))
            ->searchByRole($request->validated('roleSearch'));

        return Inertia::render('users/Index', [
            'users' => UserResource::collection($query->paginate($request->perPage())->withQueryString()),
            'status' => $request->validated('status'),
            'name' => $request->validated('name'),
            'roles' => $roles,
            'role' => $request->validated('roleSearch'),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): Response
    {
        $this->authorize('view', $user);

        return Inertia::render('users/Show', [
            'user' => new UserResource($user->load('roles.permissions')),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): Response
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
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated());

        return to_route('users.index')
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $this->userService->delete($user);

        return to_route('users.index')
            ->with('success', 'User deleted successfully');
    }

    public function toggleStatus(User $user): void
    {
        $this->authorize('toggleStatus', $user);

        $this->userService->toggleStatus($user);
    }
}
