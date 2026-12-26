<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/categories')->assertRedirect('/login');
    }

    public function test_staff_can_create_a_category(): void
    {
        $this->actingAs($this->userWithRole('staff'))
            ->post('/categories', ['name' => 'Juices', 'description' => 'Fresh juices.'])
            ->assertRedirect('/categories')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Juices']);
    }

    public function test_category_name_is_required_and_unique(): void
    {
        Category::create(['name' => 'Juices']);
        $staff = $this->userWithRole('staff');

        $this->actingAs($staff)->post('/categories', ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($staff)->post('/categories', ['name' => 'Juices'])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_staff_can_update_a_category_and_keep_its_name(): void
    {
        $category = Category::create(['name' => 'Juices']);

        $this->actingAs($this->userWithRole('staff'))
            ->put("/categories/{$category->id}", ['name' => 'Juices', 'description' => 'Updated.'])
            ->assertRedirect('/categories')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Juices', 'description' => 'Updated.']);
    }

    public function test_admin_can_delete_a_category(): void
    {
        $category = Category::create(['name' => 'Juices']);

        $this->actingAs($this->userWithRole('admin'))
            ->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('success');

        $this->assertModelMissing($category);
    }

    public function test_staff_cannot_delete_a_category(): void
    {
        $category = Category::create(['name' => 'Juices']);

        $this->actingAs($this->userWithRole('staff'))
            ->delete("/categories/{$category->id}")
            ->assertForbidden();

        $this->assertModelExists($category);
    }

    public function test_category_with_products_is_not_deleted(): void
    {
        $category = Category::create(['name' => 'Juices']);
        Product::create(['name' => 'Mango Juice', 'price' => 59, 'stock' => 10, 'category_id' => $category->id]);

        $this->actingAs($this->userWithRole('admin'))
            ->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('error');

        $this->assertModelExists($category);
    }
}
