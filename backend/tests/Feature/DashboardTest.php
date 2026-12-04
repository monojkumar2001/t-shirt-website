<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(string $orderNumber, ?string $createdAt = null): Order
    {
        $order = Order::query()->create([
            'order_number' => $orderNumber,
            'customer_name' => 'Test Customer',
            'phone' => '9876543210',
            'address' => 'House 1, Kolkata',
            'status' => 'pending',
            'channel' => 'Website',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'subtotal' => 400,
            'discount' => 0,
            'delivery_charge' => 60,
            'total' => 460,
        ]);

        if ($createdAt !== null) {
            $order->forceFill(['created_at' => $createdAt])->saveQuietly();
        }

        return $order;
    }

    public function test_dashboard_charts_use_real_order_and_category_data(): void
    {
        $user = User::factory()->create();

        $clothing = Category::query()->create(['slug' => 'clothing', 'name' => 'Clothing', 'sort_order' => 0]);
        $caps = Category::query()->create(['slug' => 'caps', 'name' => 'Caps', 'sort_order' => 1]);

        foreach (['tee-one', 'tee-two', 'tee-three'] as $slug) {
            Product::query()->create([
                'category_id' => $clothing->id,
                'slug' => $slug,
                'title' => ucfirst($slug),
                'price_cents' => 40000,
                'currency' => 'INR',
                'cutout_path' => '/cutouts/'.$slug.'.webp',
                'is_active' => true,
            ]);
        }
        Product::query()->create([
            'category_id' => $caps->id,
            'slug' => 'cap-one',
            'title' => 'Cap One',
            'price_cents' => 30000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/cap-one.webp',
            'is_active' => true,
        ]);

        // Two orders this month, one last month.
        $this->makeOrder('VV-300001');
        $this->makeOrder('VV-300002');
        $this->makeOrder('VV-300003', now()->subMonth()->startOfMonth()->addDays(2)->toDateTimeString());

        $response = $this->actingAs($user)->get('/dashboard');

        $response
            ->assertOk()
            ->assertDontSee('Demo chart')
            ->assertSee('Orders — last 6 months')
            ->assertSee('3 total')
            // Catalog mix: 3 of 4 products are Clothing (75%), 1 is Caps (25%).
            ->assertSee('Clothing')
            ->assertSee('3 · 75%')
            ->assertSee('1 · 25%')
            ->assertSee(now()->format('M'));
    }

    public function test_dashboard_without_orders_or_products_shows_empty_states(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Demo chart')
            ->assertSee('No orders yet')
            ->assertSee('No products yet');
    }
}
