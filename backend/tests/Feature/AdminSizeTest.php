<?php

namespace Tests\Feature;

use App\Models\Size;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSizeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_sizes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/sizes')
            ->assertOk()
            ->assertSee('No sizes found');

        // Create
        $this->actingAs($user)
            ->post('/admin/sizes', ['name' => 'XXL', 'sort_order' => 5])
            ->assertRedirect(route('admin.sizes.index'));

        $size = Size::query()->where('name', 'XXL')->firstOrFail();
        $this->assertSame('xxl', $size->slug);

        $this->actingAs($user)
            ->get('/admin/sizes')
            ->assertOk()
            ->assertSee('XXL');

        // Update
        $this->actingAs($user)
            ->put('/admin/sizes/'.$size->id, ['name' => '3XL', 'sort_order' => 6])
            ->assertRedirect(route('admin.sizes.index'));
        $this->assertSame('3XL', $size->fresh()->name);

        // Delete
        $this->actingAs($user)
            ->delete('/admin/sizes/'.$size->id)
            ->assertRedirect(route('admin.sizes.index'));
        $this->assertDatabaseMissing('sizes', ['id' => $size->id]);
    }

    public function test_new_size_appears_in_product_form(): void
    {
        $user = User::factory()->create();
        Size::query()->create(['slug' => 'xxl', 'name' => 'XXL', 'sort_order' => 9]);

        $this->actingAs($user)
            ->get('/admin/products/create')
            ->assertOk()
            ->assertSee('XXL');
    }

    public function test_sizes_require_login(): void
    {
        $this->get('/admin/sizes')->assertRedirect('/login');
    }
}
