<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliverySetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderVatStockTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $overrides = []): Product
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'clothing'],
            ['name' => 'Clothing', 'sort_order' => 0]
        );

        return Product::query()->create(array_merge([
            'category_id' => $category->id,
            'slug' => 'vat-tee-'.uniqid(),
            'title' => 'VAT Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/vat-tee.webp',
            'is_active' => true,
            'show_in_vitrine' => true,
        ], $overrides));
    }

    private function placeStorefrontOrder(Product $product, int $quantity)
    {
        return $this->postJson('/api/orders', [
            'customer_name' => 'Rina Das',
            'phone' => '9876543210',
            'address' => 'House 9, Lake Town',
            'city' => 'Kolkata',
            'postal_code' => '700001',
            'items' => [
                ['product_id' => $product->id, 'quantity' => $quantity, 'variant' => 'Size: M'],
            ],
        ]);
    }

    public function test_storefront_order_charges_vat_from_admin_setting(): void
    {
        DeliverySetting::current()->update(['vat_percentage' => 5]);
        $product = $this->makeProduct();

        // 2 × ₹400 = ₹800 subtotal, VAT 5% = ₹40, delivery ₹60 → ₹900.
        $this->placeStorefrontOrder($product, 2)
            ->assertCreated()
            ->assertJsonPath('data.subtotal', 800)
            ->assertJsonPath('data.vat', 40)
            ->assertJsonPath('data.delivery_charge', 60)
            ->assertJsonPath('data.total', 900);

        $this->assertDatabaseHas('orders', [
            'vat' => 40,
            'vat_rate' => 5,
            'total' => 900,
        ]);
    }

    public function test_maintain_stock_rejects_orders_beyond_stock_and_tracks_sales(): void
    {
        DeliverySetting::current()->update(['maintain_stock' => true]);
        $product = $this->makeProduct(['stock_quantity' => 3, 'sold_count' => 10]);

        // More than the 3 in stock → rejected, no order stored.
        $this->placeStorefrontOrder($product, 4)->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(3, (int) $product->fresh()->stock_quantity);

        // Within stock → stock drops, sold count rises.
        $this->placeStorefrontOrder($product, 2)->assertCreated();
        $fresh = $product->fresh();
        $this->assertSame(1, (int) $fresh->stock_quantity);
        $this->assertSame(12, (int) $fresh->sold_count);
    }

    public function test_without_maintain_stock_orders_ignore_stock_but_count_sales(): void
    {
        DeliverySetting::current()->update(['maintain_stock' => false]);
        $product = $this->makeProduct(['stock_quantity' => 0, 'sold_count' => 0]);

        $this->placeStorefrontOrder($product, 5)->assertCreated();

        $fresh = $product->fresh();
        $this->assertSame(0, (int) $fresh->stock_quantity);
        $this->assertSame(5, (int) $fresh->sold_count);
    }

    public function test_vitrine_marks_product_sold_out_when_maintained_stock_is_empty(): void
    {
        DeliverySetting::current()->update([
            'maintain_stock' => true,
            'show_sold_count' => true,
        ]);
        $product = $this->makeProduct(['stock_quantity' => 0, 'sold_count' => 7]);
        $product->variants()->create([
            'sku' => 'VAT-TEE-M',
            'options' => ['M'],
            'price_cents' => 40000,
            'available' => true,
        ]);

        $this->getJson('/api/vitrine')
            ->assertOk()
            ->assertJsonPath('items.0.product.sold_count', 7)
            ->assertJsonPath('items.0.product.variants.0.available', false);
    }

    public function test_pos_order_applies_vat_after_discount(): void
    {
        DeliverySetting::current()->update(['vat_percentage' => 5]);
        $product = $this->makeProduct();
        $user = User::factory()->create();

        // ₹400 − ₹100 discount = ₹300 taxable, VAT 5% = ₹15, delivery ₹60.
        $this->actingAs($user)->post('/admin/orders', [
            'customer_name' => 'Walk-in Buyer',
            'phone' => '9876543210',
            'address' => 'Shop counter',
            'channel' => 'Walk-in',
            'payment_method' => 'Cash',
            'delivery_area' => 'inside',
            'discount' => 100,
            'items' => [
                ['product_id' => $product->id, 'qty' => 1],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Walk-in Buyer',
            'vat' => 15,
            'total' => 375,
        ]);
    }
}
