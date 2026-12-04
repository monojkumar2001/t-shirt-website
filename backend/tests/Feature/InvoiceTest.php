<?php

namespace Tests\Feature;

use App\Models\DeliverySetting;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(): Order
    {
        $order = Order::query()->create([
            'order_number' => 'VV-200001',
            'customer_name' => 'Rina Das',
            'phone' => '9876543210',
            'email' => 'rina@example.com',
            'address' => 'House 9, Lake Town',
            'status' => 'pending',
            'channel' => 'Website',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'subtotal' => 400,
            'discount' => 0,
            'vat' => 20,
            'vat_rate' => 5,
            'delivery_charge' => 120,
            'total' => 540,
        ]);

        $order->items()->create([
            'product_title' => 'City Tee',
            'variant' => 'Size: M',
            'quantity' => 1,
            'unit_price' => 400,
            'line_total' => 400,
        ]);

        return $order;
    }

    public function test_invoice_uses_shop_information_from_admin_settings(): void
    {
        DeliverySetting::current()->update([
            'business_name' => 'Acme Fashion',
            'shop_email' => 'hello@acme.test',
            'shop_phone' => '+91 99999 88888',
            'shop_address' => '12 Park Street',
            'shop_country' => 'India',
            'vat_percentage' => 5,
        ]);

        $order = $this->makeOrder();

        $this->get('/invoice/'.$order->order_number)
            ->assertOk()
            ->assertSee('Acme Fashion')
            ->assertSee('hello@acme.test')
            ->assertSee('+91 99999 88888')
            ->assertSee('12 Park Street, India')
            ->assertSee('₹ 400.00')
            // VAT 5% of ₹400 shows as its own line with the rate labelled.
            ->assertSee('VAT/TAX (5%)')
            ->assertSee('₹ 20.00')
            ->assertDontSee('00000 00000')
            ->assertDontSee('info@vibesveste.com');
    }

    public function test_invoice_hides_shop_contact_lines_that_admin_left_empty(): void
    {
        $order = $this->makeOrder();

        $this->get('/invoice/'.$order->order_number)
            ->assertOk()
            ->assertSee('Rina Das')
            ->assertDontSee('00000 00000')
            ->assertDontSee('info@vibesveste.com')
            ->assertDontSee('Phone: </p>', false);
    }
}
