<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creating_a_category_generates_a_slug_and_can_reopen_the_form(): void
    {
        $attributes = ['name' => 'Video Cameras', 'description' => 'Studio gear', 'status' => false];

        $this->actingAs($this->userWithPermission('categories.create'))
            ->post(route('categories.store'), [...$attributes, 'save_another' => true])
            ->assertRedirect(route('categories.create'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas(Category::class, [...$attributes, 'slug' => 'video-cameras']);
    }

    public function test_renaming_a_category_updates_its_slug(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras']);

        $this->actingAs($this->userWithPermission('categories.update'))
            ->put(route('categories.update', $category), ['name' => 'Digital Cameras'])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas(Category::class, [
            'id' => $category->id,
            'name' => 'Digital Cameras',
            'slug' => 'digital-cameras',
        ]);
    }

    public function test_toggling_an_active_category_deactivates_it(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras', 'status' => true]);

        $this->actingAs($this->userWithPermission('categories.toggle-status'))
            ->post(route('categories.toggle.status', $category))
            ->assertOk();

        $this->assertFalse($category->refresh()->status);
    }

    public function test_unauthorized_category_writes_are_rejected_before_validation(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras']);

        $this->actingAs(User::factory()->create());
        $this->post(route('categories.store'))->assertForbidden();
        $this->patch(route('categories.update', $category))->assertForbidden();
    }

    private function userWithPermission(string $permission): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate($permission));

        return $user;
    }
}
