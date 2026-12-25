<?php

namespace Tests\Feature;

use App\Enum\PermissionEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UserDeactivationTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith([true])]
    #[TestWith([false])]
    public function test_deactivation_revokes_only_the_target_users_sessions_and_remember_token(bool $toggle): void
    {
        config(['session.driver' => 'database']);
        $admin = User::factory()->create();
        $permission = $toggle ? PermissionEnum::UserToggleStatus : PermissionEnum::UserUpdate;
        $admin->givePermissionTo(Permission::findOrCreate($permission->value));
        $user = User::factory()->create(['status' => true, 'remember_token' => 'old-token']);
        $user->assignRole(Role::findOrCreate('Staff'));

        foreach (['phone' => $user, 'desktop' => $user, 'admin' => $admin] as $id => $owner) {
            DB::table('sessions')->insert([
                'id' => $id,
                'user_id' => $owner->id,
                'payload' => '',
                'last_activity' => now()->timestamp,
            ]);
        }

        $this->actingAs($admin);
        if ($toggle) {
            $this->post(route('users.toggle.status', $user))->assertOk();
        } else {
            $this->patch(route('users.update', $user), ['name' => $user->name, 'status' => false])
                ->assertRedirect(route('users.index'));
        }

        $this->assertFalse($user->refresh()->status);
        $this->assertNull($user->remember_token);
        $this->assertTrue($user->hasRole('Staff'));
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertDatabaseHas('sessions', ['id' => 'admin', 'user_id' => $admin->id]);
        $this->assertAuthenticatedAs($admin);
    }

    public function test_an_inactive_user_with_a_remaining_session_is_logged_out(): void
    {
        $this->actingAs(User::factory()->create(['status' => false]))
            ->withSession(['private_data' => 'old'])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('private_data');

        $this->assertGuest();
    }
}
