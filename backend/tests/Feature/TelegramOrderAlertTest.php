<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliverySetting;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramOrderAlertTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(): Product
    {
        $category = Category::query()->create([
            'slug' => 'clothing',
            'name' => 'Clothing',
            'sort_order' => 0,
        ]);

        return Product::query()->create([
            'category_id' => $category->id,
            'slug' => 'classic-tee',
            'title' => 'Classic Tee',
            'price_cents' => 40000,
            'currency' => 'INR',
            'cutout_path' => '/cutouts/classic-tee.webp',
            'is_active' => true,
        ]);
    }

    private function configureTelegram(bool $enabled): void
    {
        DeliverySetting::current()->update([
            'telegram_bot_token' => '123456:test-token',
            'telegram_chat_id' => '998877',
            'telegram_alerts_enabled' => $enabled,
        ]);
    }

    private function placeOrder(Product $product): void
    {
        $this->postJson('/api/orders', [
            'customer_name' => 'Rina Das',
            'phone' => '9876543210',
            'address' => 'House 9, Lake Town',
            'city' => 'Kolkata',
            'postal_code' => '700001',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'variant' => 'Size: M'],
            ],
        ])->assertCreated();
    }

    public function test_new_storefront_order_sends_telegram_alert_when_enabled(): void
    {
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true, 'result' => []], 200),
        ]);
        $this->configureTelegram(true);
        $product = $this->makeProduct();

        $this->placeOrder($product);

        Http::assertSent(function (ClientRequest $request) {
            $data = $request->data();

            return $request->url() === 'https://api.telegram.org/bot123456:test-token/sendMessage'
                && ($data['chat_id'] ?? null) === '998877'
                && str_contains((string) ($data['text'] ?? ''), 'VV-')
                && str_contains((string) ($data['text'] ?? ''), 'Classic Tee')
                && str_contains((string) ($data['text'] ?? ''), 'Rina Das');
        });
    }

    public function test_no_telegram_alert_when_alerts_are_disabled(): void
    {
        Http::fake();
        $this->configureTelegram(false);
        $product = $this->makeProduct();

        $this->placeOrder($product);

        Http::assertNothingSent();
    }

    public function test_order_still_succeeds_when_telegram_is_down(): void
    {
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => false, 'description' => 'chat not found'], 400),
        ]);
        $this->configureTelegram(true);
        $product = $this->makeProduct();

        $this->placeOrder($product);

        $this->assertDatabaseCount('orders', 1);
    }
}
