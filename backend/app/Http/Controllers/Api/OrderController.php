<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliverySetting;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Services\TelegramNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Storefront checkout — creates the real order in the backend (the
     * same orders table the admin panel manages) and returns the public
     * invoice links so the customer can download their invoice.
     */
    public function store(Request $request, TelegramNotifier $telegram): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'delivery_area' => ['nullable', 'string', Rule::in(['inside', 'outside'])],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.variant' => ['nullable', 'string', 'max:255'],
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $products = Product::query()
                ->whereIn('id', collect($data['items'])->pluck('product_id'))
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lines = [];

            foreach ($data['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                if (! $product) {
                    continue;
                }

                // Price always comes from the product in the database,
                // never from what the browser sent.
                $qty = (int) $item['quantity'];
                $unit = round($product->price_cents / 100, 2);
                $lineTotal = round($unit * $qty, 2);
                $subtotal += $lineTotal;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit' => $unit,
                    'line_total' => $lineTotal,
                    'variant' => $item['variant'] ?? null,
                ];
            }

            $address = trim($data['address']).', '.trim($data['city']).' - '.trim($data['postal_code']);

            // Delivery charge is calculated here from the admin delivery
            // settings (mode / area / district / free-above threshold) —
            // the browser only chooses the area or district, never a price.
            $setting = DeliverySetting::current();
            $districtId = isset($data['district_id']) ? (int) $data['district_id'] : null;
            $deliveryCharge = $setting->deliveryChargeFor(
                $subtotal,
                $data['delivery_area'] ?? null,
                $districtId,
            );

            $deliveryArea = match ($setting->mode) {
                'regular' => $data['delivery_area'] ?? 'inside',
                'specific' => $districtId
                    ? mb_substr((string) (District::query()->find($districtId)?->name ?? 'specific'), 0, 20)
                    : 'specific',
                default => null,
            };

            // Quantity wanted per product (one product can appear on
            // several lines with different variants).
            $quantities = [];
            foreach ($lines as $line) {
                $quantities[$line['product']->id] = ($quantities[$line['product']->id] ?? 0) + $line['quantity'];
            }

            // "Maintain Stock" (Shop Setting): reject the order when the
            // shop does not have enough units left.
            if ($setting->maintain_stock) {
                foreach ($quantities as $productId => $qty) {
                    $product = $products->get($productId);
                    if ($product && ! $setting->stockAllows($product, $qty)) {
                        throw ValidationException::withMessages([
                            'items' => ["Not enough stock for \"{$product->title}\" — only {$product->stock_quantity} left."],
                        ]);
                    }
                }
            }

            // VAT from the admin VAT % setting, on the (discount-free)
            // storefront subtotal.
            $vat = $setting->vatAmountFor($subtotal);

            $order = Order::query()->create([
                'order_number' => 'TMP-'.uniqid(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'address' => $address,
                'ip_address' => $request->ip(),
                'status' => 'pending',
                'channel' => 'Website',
                'payment_method' => $data['payment_method'] ?? 'Cash on Delivery',
                'payment_status' => 'pending',
                'delivery_area' => $deliveryArea,
                'delivery_charge' => $deliveryCharge,
                'subtotal' => $subtotal,
                'discount' => 0,
                'vat' => $vat,
                'vat_rate' => $setting->vatRate() > 0 ? $setting->vatRate() : null,
                'total' => $subtotal + $vat + $deliveryCharge,
                'internal_note' => $data['notes'] ?? null,
            ]);

            $order->update([
                'order_number' => 'VV-'.(100000 + $order->id),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_title' => $line['product']->title,
                    'variant' => $line['variant'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit'],
                    'line_total' => $line['line_total'],
                ]);
            }

            foreach ($quantities as $productId => $qty) {
                $products->get($productId)?->recordSale($qty, (bool) $setting->maintain_stock);
            }

            return $order;
        });

        // Telegram new-order alert (Shop Setting → Telegram Order Alert).
        // The notifier swallows failures, so checkout never breaks on it.
        $telegram->notifyNewOrder($order);

        $invoiceUrl = route('invoice.public', ['orderNumber' => $order->order_number]);

        return response()->json([
            'data' => [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'phone' => $order->phone,
                'item_count' => (int) $order->items()->sum('quantity'),
                'subtotal' => (float) $order->subtotal,
                'vat' => (float) $order->vat,
                'delivery_charge' => (float) $order->delivery_charge,
                'total' => (float) $order->total,
                'invoice_url' => $invoiceUrl,
                'invoice_download_url' => route('invoice.pdf', ['orderNumber' => $order->order_number]),
            ],
        ], 201);
    }
}
