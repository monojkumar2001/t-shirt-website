<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Country;
use App\Models\DeliveryDistrictCharge;
use App\Models\DeliverySetting;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_order_is_created_and_returns_invoice_links(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'classic-tee',
            'title' => 'Classic Tee',
            'price_cents' => 5600,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_name' => 'Manoj Kumar',
            'phone' => '+8801757859893',
            'address' => 'House 1, Road 2',
            'city' => 'Kolkata',
            'postal_code' => '700001',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'variant' => 'Size: M'],
            ],
        ]);

        // Default delivery settings: regular mode, inside Kolkata ₹60.
        $response
            ->assertCreated()
            ->assertJsonPath('data.item_count', 2)
            ->assertJsonPath('data.subtotal', 112)
            ->assertJsonPath('data.delivery_charge', 60)
            ->assertJsonPath('data.total', 172)
            ->assertJsonStructure(['data' => ['order_number', 'invoice_url', 'invoice_download_url']]);

        $orderNumber = $response->json('data.order_number');

        $this->assertDatabaseHas('orders', [
            'order_number' => $orderNumber,
            'customer_name' => 'Manoj Kumar',
            'channel' => 'Website',
            'delivery_charge' => 60,
            'total' => 172,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'product_title' => 'Classic Tee',
            'quantity' => 2,
            'line_total' => 112,
        ]);

        // The customer invoice link returned to the frontend actually opens.
        $this->get($response->json('data.invoice_url'))
            ->assertOk()
            ->assertSee($orderNumber)
            ->assertSee('Classic Tee');
    }

    public function test_customer_and_admin_download_invoice_pdf_directly(): void
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'classic-tee',
            'title' => 'Classic Tee',
            'price_cents' => 5600,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'is_active' => true,
        ]);

        $created = $this->postJson('/api/orders', [
            'customer_name' => 'Manoj Kumar',
            'phone' => '+8801757859893',
            'address' => 'House 1, Road 2',
            'city' => 'Kolkata',
            'postal_code' => '700001',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'variant' => 'Size: M'],
            ],
        ])->assertCreated();

        $order = Order::query()->where('order_number', $created->json('data.order_number'))->firstOrFail();
        $downloadUrl = $created->json('data.invoice_download_url');
        $this->assertStringEndsWith('/pdf', $downloadUrl);

        // Customer: direct download — PDF attachment, not a print page.
        $customerPdf = $this->get($downloadUrl);
        $customerPdf->assertOk();
        $this->assertSame('application/pdf', $customerPdf->headers->get('content-type'));
        $this->assertStringContainsString(
            'attachment; filename=invoice-'.$order->order_number.'.pdf',
            (string) $customerPdf->headers->get('content-disposition'),
        );
        $this->assertStringStartsWith('%PDF', (string) $customerPdf->getContent());

        // Admin: same direct PDF from the order page button route.
        $user = User::factory()->create();
        $adminPdf = $this->actingAs($user)->get(route('admin.orders.invoice.pdf', $order));
        $adminPdf->assertOk();
        $this->assertSame('application/pdf', $adminPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', (string) $adminPdf->getContent());
    }

    public function test_storefront_order_applies_outside_charge_and_free_above_threshold(): void
    {
        $category = Category::query()->create(['slug' => 'clothing', 'name' => 'Clothing', 'sort_order' => 0]);
        $product = Product::query()->create([
            'category_id' => $category->id, 'slug' => 'classic-tee', 'title' => 'Classic Tee',
            'price_cents' => 5600, 'currency' => 'INR', 'cutout_path' => '/cutouts/classic-tee.webp', 'is_active' => true,
        ]);

        DeliverySetting::current()->update([
            'mode' => 'regular', 'inside_charge' => 60, 'outside_charge' => 120, 'free_above' => 999,
        ]);

        $payload = [
            'customer_name' => 'Manoj Kumar', 'phone' => '+8801757859893',
            'address' => 'House 1, Road 2', 'city' => 'Howrah', 'postal_code' => '711101',
            'delivery_area' => 'outside',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ];

        $this->postJson('/api/orders', $payload)
            ->assertCreated()
            ->assertJsonPath('data.delivery_charge', 120)
            ->assertJsonPath('data.total', 176);

        // Subtotal (₹56) now reaches the free-above threshold → no charge.
        DeliverySetting::current()->update(['free_above' => 50]);

        $this->postJson('/api/orders', $payload)
            ->assertCreated()
            ->assertJsonPath('data.delivery_charge', 0)
            ->assertJsonPath('data.total', 56);
    }

    public function test_storefront_order_applies_specific_district_charge_and_default(): void
    {
        $category = Category::query()->create(['slug' => 'clothing', 'name' => 'Clothing', 'sort_order' => 0]);
        $product = Product::query()->create([
            'category_id' => $category->id, 'slug' => 'classic-tee', 'title' => 'Classic Tee',
            'price_cents' => 5600, 'currency' => 'INR', 'cutout_path' => '/cutouts/classic-tee.webp', 'is_active' => true,
        ]);
        $country = Country::query()->create(['slug' => 'india', 'name' => 'India', 'code' => 'IN']);
        $state = State::query()->create(['country_id' => $country->id, 'slug' => 'west-bengal', 'name' => 'West Bengal']);
        $kolkata = District::query()->create(['state_id' => $state->id, 'slug' => 'kolkata', 'name' => 'Kolkata']);
        $howrah = District::query()->create(['state_id' => $state->id, 'slug' => 'howrah', 'name' => 'Howrah']);
        DeliveryDistrictCharge::query()->create(['district_id' => $kolkata->id, 'charge' => 70]);

        DeliverySetting::current()->update(['mode' => 'specific', 'default_charge' => 120]);

        $payload = [
            'customer_name' => 'Manoj Kumar', 'phone' => '+8801757859893',
            'address' => 'House 1, Road 2', 'city' => 'Kolkata', 'postal_code' => '700001',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ];

        // District with its own configured charge.
        $this->postJson('/api/orders', [...$payload, 'district_id' => $kolkata->id])
            ->assertCreated()
            ->assertJsonPath('data.delivery_charge', 70)
            ->assertJsonPath('data.total', 126);

        // District without a configured charge falls back to the default.
        $this->postJson('/api/orders', [...$payload, 'district_id' => $howrah->id])
            ->assertCreated()
            ->assertJsonPath('data.delivery_charge', 120)
            ->assertJsonPath('data.total', 176);

        // Free delivery mode never charges.
        DeliverySetting::current()->update(['mode' => 'free']);
        $this->postJson('/api/orders', [...$payload, 'district_id' => $kolkata->id])
            ->assertCreated()
            ->assertJsonPath('data.delivery_charge', 0)
            ->assertJsonPath('data.total', 56);
    }

    public function test_shop_setting_api_exposes_delivery_districts(): void
    {
        $country = Country::query()->create(['slug' => 'india', 'name' => 'India', 'code' => 'IN']);
        $state = State::query()->create(['country_id' => $country->id, 'slug' => 'west-bengal', 'name' => 'West Bengal']);
        $kolkata = District::query()->create(['state_id' => $state->id, 'slug' => 'kolkata', 'name' => 'Kolkata']);
        DeliveryDistrictCharge::query()->create(['district_id' => $kolkata->id, 'charge' => 70]);
        DeliverySetting::current()->update(['mode' => 'specific', 'default_charge' => 120]);

        $this->getJson('/api/shop-setting')
            ->assertOk()
            ->assertJsonPath('data.delivery.mode', 'specific')
            ->assertJsonPath('data.delivery.default_charge', 120)
            ->assertJsonPath('data.delivery.districts.0.name', 'Kolkata')
            ->assertJsonPath('data.delivery.districts.0.state', 'West Bengal')
            ->assertJsonPath('data.delivery.districts.0.charge', 70);
    }

    public function test_storefront_order_rejects_unknown_product(): void
    {
        $this->postJson('/api/orders', [
            'customer_name' => 'Manoj Kumar',
            'phone' => '+8801757859893',
            'address' => 'House 1, Road 2',
            'city' => 'Kolkata',
            'postal_code' => '700001',
            'items' => [
                ['product_id' => 999999, 'quantity' => 1],
            ],
        ])->assertUnprocessable()->assertJsonValidationErrors('items.0.product_id');

        $this->assertDatabaseCount('orders', 0);
    }
}
