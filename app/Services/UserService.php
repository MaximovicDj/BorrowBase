<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserService
{
    /**
     * @param  array{name: string, status?: bool|int|string|null, role?: array<int, int|string>|null}  $attributes
     */
    public function update(User $user, array $attributes): void
    {
        DB::transaction(function () use ($user, $attributes): void {
            $roleIds = $attributes['role'] ?? null;
            unset($attributes['role']);

            $this->saveUser($user, $attributes);

            if ($roleIds !== null) {
                $user->syncRoles(array_map('intval', $roleIds));
            }
        });
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    public function toggleStatus(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $this->saveUser($user, ['status' => ! $user->status]);
        });
    }

    /**
     * @param  array{name?: string, status?: bool|int|string|null}  $attributes
     */
    private function saveUser(User $user, array $attributes): void
    {
        $user->fill($attributes);
        $deactivating = $user->isDirty('status') && ! $user->status;

        if ($deactivating) {
            $user->setRememberToken(null);
        }

        $user->save();

        if ($deactivating && config('session.driver') === 'database') {
            DB::connection(config('session.connection'))
                ->table(config('session.table'))
                ->where('user_id', $user->getKey())
                ->delete();
        }
    }
}
