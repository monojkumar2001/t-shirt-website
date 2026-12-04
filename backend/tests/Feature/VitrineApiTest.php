<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class VitrineApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_vitrine_uses_product_price_and_old_price_not_stale_variant_price(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'city-tee',
            'title' => 'City Tee',
            'price_cents' => 40000,
            'old_price_cents' => 50000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/city-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'is_active' => true,
            'show_in_vitrine' => true,
            'sort_order' => 0,
        ]);
        // Seeded/stale variant price that no longer matches the product price.
        $product->variants()->create([
            'sku' => 'CITY-TEE-M',
            'options' => ['M'],
            'price_cents' => 5000,
            'available' => true,
        ]);

        $response = $this->getJson('/api/vitrine');

        $response
            ->assertOk()
            ->assertJsonPath('items.0.title', 'City Tee')
            ->assertJsonPath('items.0.product.price', '₹400.00')
            ->assertJsonPath('items.0.product.was', '₹500.00')
            ->assertJsonPath('items.0.product.variants.0.price', '₹400.00')
            ->assertJsonPath('items.0.product.variants.0.was', '₹500.00');
    }

    public function test_vitrine_cached_payload_contains_only_plain_arrays(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'city-tee',
            'title' => 'City Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/city-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'is_active' => true,
            'show_in_vitrine' => true,
            'sort_order' => 0,
        ]);
        $product->variants()->create([
            'sku' => 'CITY-TEE-M',
            'options' => ['M'],
            'price_cents' => 40000,
            'available' => true,
        ]);

        $this->getJson('/api/vitrine')->assertOk();

        // The file cache serializes the payload; a Collection anywhere in it
        // comes back as __PHP_Incomplete_Class and empties the storefront.
        $payload = Cache::get('vitrine.payload');

        $this->assertIsArray($payload['items']);
        $this->assertIsArray($payload['items'][0]['product']['variants']);
        $this->assertIsArray($payload['items'][0]['product']['colors']);
        $this->assertIsArray($payload['items'][0]['product']['sizes']);

        // A second request serves the cached payload and must stay intact.
        $this->getJson('/api/vitrine')
            ->assertJsonPath('items.0.title', 'City Tee')
            ->assertJsonPath('items.0.product.price', '₹400.00');
    }

    public function test_vitrine_cache_is_forgotten_when_a_product_price_changes(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'city-tee',
            'title' => 'City Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/city-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'is_active' => true,
            'show_in_vitrine' => true,
            'sort_order' => 0,
        ]);

        $this->getJson('/api/vitrine')->assertJsonPath('items.0.product.price', '₹400.00');

        $product->update(['price_cents' => 45000, 'old_price_cents' => 60000]);

        $this->getJson('/api/vitrine')
            ->assertJsonPath('items.0.product.price', '₹450.00')
            ->assertJsonPath('items.0.product.was', '₹600.00');
    }

    public function test_vitrine_hides_old_price_when_it_is_not_higher_than_selling_price(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'plain-tee',
            'title' => 'Plain Tee',
            'price_cents' => 40000,
            'old_price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/plain-tee.webp',
            'cutout_width' => 600,
            'cutout_height' => 900,
            'is_active' => true,
            'show_in_vitrine' => true,
            'sort_order' => 0,
        ]);
        $product->variants()->create([
            'sku' => 'PLAIN-TEE-M',
            'options' => ['M'],
            'price_cents' => 40000,
            'available' => true,
        ]);

        $response = $this->getJson('/api/vitrine');

        $response
            ->assertOk()
            ->assertJsonPath('items.0.product.price', '₹400.00')
            ->assertJsonPath('items.0.product.was', '')
            ->assertJsonPath('items.0.product.variants.0.was', '');
    }
}
