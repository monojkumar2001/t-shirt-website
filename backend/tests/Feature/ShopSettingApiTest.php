<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliverySetting;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopSettingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_setting_api_exposes_public_shop_information(): void
    {
        DeliverySetting::current()->update([
            'business_name' => 'Acme Fashion',
            'shop_email' => 'hello@acme.test',
            'shop_phone' => '+91 99999 88888',
            'shop_country' => 'India',
            'shop_address' => '12 Park Street',
            'shop_bio' => 'Everyday clothing, made well.',
        ]);

        $this->getJson('/api/shop-setting')
            ->assertOk()
            ->assertJsonPath('data.shop.name', 'Acme Fashion')
            ->assertJsonPath('data.shop.email', 'hello@acme.test')
            ->assertJsonPath('data.shop.phone', '+91 99999 88888')
            ->assertJsonPath('data.shop.address', '12 Park Street')
            ->assertJsonPath('data.shop.bio', 'Everyday clothing, made well.');
    }

    public function test_products_api_reports_variant_based_stock_for_feeds(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);

        $available = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'in-stock-tee',
            'title' => 'In Stock Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/in-stock-tee.webp',
            'is_active' => true,
        ]);
        $available->variants()->create([
            'sku' => 'IN-STOCK-M',
            'options' => ['M'],
            'price_cents' => 40000,
            'available' => true,
        ]);

        $soldOut = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'sold-out-tee',
            'title' => 'Sold Out Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/sold-out-tee.webp',
            'is_active' => true,
        ]);
        $soldOut->variants()->create([
            'sku' => 'SOLD-OUT-M',
            'options' => ['M'],
            'price_cents' => 40000,
            'available' => false,
        ]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('data.0.in_stock', true)
            ->assertJsonPath('data.1.in_stock', false);
    }

    public function test_products_api_detailed_list_includes_descriptions_for_feeds(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'feed-tee',
            'title' => 'Feed Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/feed-tee.webp',
            'description' => 'Soft cotton feed tee.',
            'is_active' => true,
        ]);
        $product->details()->create([
            'detail_type' => 'Material',
            'description' => '100% cotton',
            'sort_order' => 0,
        ]);

        // Plain list stays light; ?detailed=1 carries the feed fields.
        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonMissingPath('data.0.description');

        $this->getJson('/api/products?detailed=1')
            ->assertOk()
            ->assertJsonPath('data.0.description', 'Soft cotton feed tee.')
            ->assertJsonPath('data.0.details.0.detail_type', 'Material')
            ->assertJsonPath('data.0.details.0.description', '100% cotton');
    }
}
