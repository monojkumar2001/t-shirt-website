<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_response_includes_commerce_details_images_and_seo(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'classic-tee',
            'product_code' => 'TEE-001',
            'title' => 'Classic Tee',
            'description' => 'A classic tee.',
            'price_cents' => 120000,
            'buy_price_cents' => 70000,
            'old_price_cents' => 150000,
            'stock_quantity' => 25,
            'sold_count' => 40,
            'warranty' => '7 days replacement',
            'return_policy' => 'Return within 7 days.',
            'whatsapp_number' => '+8801000000000',
            'delivery_time' => '2-3 working days',
            'seo_title' => 'Classic Tee - Shop',
            'seo_description' => 'Buy the classic tee.',
            'seo_keywords' => 'tee, cotton',
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'is_active' => true,
        ]);
        $product->details()->create([
            'detail_type' => 'Material',
            'description' => '100% cotton',
            'sort_order' => 0,
        ]);
        $product->images()->create([
            'path' => 'products/classic-tee-front.webp',
            'alt_text' => 'Front view',
            'sort_order' => 0,
        ]);

        $response = $this->getJson('/api/products/classic-tee');

        $response
            ->assertOk()
            ->assertJsonPath('data.product_code', 'TEE-001')
            ->assertJsonPath('data.price_cents', 120000)
            ->assertJsonPath('data.old_price_cents', 150000)
            ->assertJsonPath('data.stock_quantity', 25)
            ->assertJsonPath('data.sold_count', 40)
            ->assertJsonPath('data.warranty', '7 days replacement')
            ->assertJsonPath('data.return_policy', 'Return within 7 days.')
            ->assertJsonPath('data.whatsapp_number', '+8801000000000')
            ->assertJsonPath('data.delivery_time', '2-3 working days')
            ->assertJsonPath('data.details.0.detail_type', 'Material')
            ->assertJsonPath('data.details.0.description', '100% cotton')
            ->assertJsonPath('data.images.0.path', '/products/classic-tee-front.webp')
            ->assertJsonPath('data.images.0.alt_text', 'Front view')
            ->assertJsonPath('data.seo.title', 'Classic Tee - Shop')
            ->assertJsonPath('data.seo.description', 'Buy the classic tee.')
            ->assertJsonPath('data.seo.keywords', 'tee, cotton')
            ->assertJsonMissingPath('data.buy_price_cents');
    }
}
