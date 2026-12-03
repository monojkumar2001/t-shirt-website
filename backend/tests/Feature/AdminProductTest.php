<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_product_with_prices_details_images_and_seo(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'title' => 'Classic Tee',
            'product_code' => 'TEE-001',
            'price' => '1200.00',
            'buy_price' => '700.00',
            'old_price' => '1500.00',
            'stock_quantity' => 25,
            'sold_count' => 40,
            'warranty' => '7 days replacement',
            'return_policy' => 'Return within 7 days.',
            'whatsapp_number' => '+8801000000000',
            'delivery_time' => '2-3 working days',
            'seo_title' => 'Classic Tee - Shop',
            'seo_description' => 'Buy the classic tee.',
            'seo_keywords' => 'tee, cotton',
            'details' => [
                ['detail_type' => 'Material', 'description' => '100% cotton'],
                ['detail_type' => '', 'description' => ''],
            ],
            'images' => [
                ['path' => '/products/classic-tee-front.webp', 'alt_text' => 'Front view'],
            ],
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'sort_order' => 0,
            'is_active' => '1',
            'show_in_vitrine' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        $product = Product::query()->where('product_code', 'TEE-001')->first();
        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertNotNull($product);
        $this->assertSame(120000, $product->price_cents);
        $this->assertSame(70000, $product->buy_price_cents);
        $this->assertSame(150000, $product->old_price_cents);
        $this->assertSame(25, $product->stock_quantity);
        $this->assertDatabaseHas('product_details', [
            'product_id' => $product->id,
            'detail_type' => 'Material',
            'description' => '100% cotton',
        ]);
        $this->assertDatabaseCount('product_details', 1);
        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'path' => '/products/classic-tee-front.webp',
            'alt_text' => 'Front view',
        ]);
    }

    public function test_admin_price_update_syncs_variants_that_followed_the_old_price(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'classic-tee',
            'title' => 'Classic Tee',
            'price_cents' => 5000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'sort_order' => 0,
            'is_active' => true,
            'show_in_vitrine' => true,
        ]);
        $following = $product->variants()->create([
            'sku' => 'CLASSIC-TEE-M',
            'options' => ['M'],
            'price_cents' => 5000,
            'available' => true,
        ]);
        $custom = $product->variants()->create([
            'sku' => 'CLASSIC-TEE-XL',
            'options' => ['XL'],
            'price_cents' => 7000,
            'available' => true,
        ]);

        $response = $this->actingAs($user)->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'title' => 'Classic Tee',
            'price' => '400.00',
            'old_price' => '500.00',
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'sort_order' => 0,
            'is_active' => '1',
            'show_in_vitrine' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        // Update seshe edit page-e na theke product list-e fire jabe.
        $response->assertRedirect(route('admin.products.index'));
        $this->assertSame(40000, $following->refresh()->price_cents);
        $this->assertSame(7000, $custom->refresh()->price_cents);
    }

    public function test_admin_product_form_renders_new_sections(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.products.create'));

        $response
            ->assertOk()
            ->assertSee('Product code')
            ->assertSee('Buy price')
            ->assertSee('Old price')
            ->assertSee('Current price')
            ->assertSee('Stock quantity')
            ->assertSee('Sold count')
            ->assertSee('Warranty')
            ->assertSee('Additional Product Details')
            ->assertSee('Product Images')
            ->assertSee('Delivery &amp; Return Policy', false)
            ->assertSee('WhatsApp Order')
            ->assertSee('Delivery Time')
            ->assertSee('SEO (storefront)');
    }

    public function test_admin_rejects_detail_row_with_type_but_no_description(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'title' => 'Classic Tee',
            'price' => '1200.00',
            'details' => [
                ['detail_type' => 'Material', 'description' => ''],
            ],
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'sort_order' => 0,
        ]);

        $response->assertSessionHasErrors('details.0.detail_type');
        $this->assertDatabaseCount('products', 0);
    }
}
