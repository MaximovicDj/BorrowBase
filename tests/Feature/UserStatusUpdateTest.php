<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class UserStatusUpdateTest extends TestCase
{
    public function test_status_can_be_mass_assigned_to_activate_a_user(): void
    {
        $user = new User;
        $user->setRawAttributes(['status' => 0], sync: true);

        $user->fill(['status' => true]);

        $this->assertTrue($user->status);
        $this->assertTrue($user->isDirty('status'));
    }

    public function test_status_can_be_mass_assigned_to_deactivate_a_user(): void
    {
        $user = new User;
        $user->setRawAttributes(['status' => 1], sync: true);

        $user->fill(['status' => false]);

        $this->assertFalse($user->status);
        $this->assertTrue($user->isDirty('status'));
    }
}
