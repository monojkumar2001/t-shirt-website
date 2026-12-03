<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliverySetting;
use App\Models\Order;
use App\Models\Product;
use App\Services\TelegramNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orders = Order::query()
            ->withCount('items')
            ->when($request->filled('q'), function ($query) use ($request) {
                // "#VV-100001", "100001", phone, name or a price like "520" / "₹520.00"
                $q = ltrim(trim($request->string('q')->toString()), '#');
                $price = preg_replace('/[^0-9.]/', '', $q);
                $query->where(function ($inner) use ($q, $price) {
                    $inner->where('order_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%");
                    if ($price !== '' && is_numeric($price)) {
                        $inner->orWhere('total', (float) $price);
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(50)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::statuses(),
            'statusCounts' => $statusCounts,
            'totalOrders' => (int) $statusCounts->sum(),
        ]);
    }

    /** POS — create order */
    public function create(): View
    {
        $setting = DeliverySetting::current();

        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('title')
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'title' => $product->title,
                'price' => round($product->price_cents / 100, 2),
                'image' => $product->cutout_path ? url($product->cutout_path) : null,
            ])
            ->values();

        return view('admin.orders.create', [
            'products' => $products,
            'insideCharge' => $setting->mode === 'free' ? 0 : (float) ($setting->inside_charge ?? 0),
            'outsideCharge' => $setting->mode === 'free' ? 0 : (float) ($setting->outside_charge ?? 0),
            'isFreeDelivery' => $setting->mode === 'free',
        ]);
    }

    public function store(Request $request, TelegramNotifier $telegram): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'channel' => ['required', 'string', Rule::in(['Website', 'Facebook', 'WhatsApp', 'Phone', 'Walk-in'])],
            'payment_method' => ['required', 'string', 'max:50'],
            'delivery_area' => ['required', Rule::in(['inside', 'outside'])],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'internal_note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $setting = DeliverySetting::current();

        $order = DB::transaction(function () use ($data, $setting, $request) {
            $subtotal = 0;
            $lines = [];

            $products = Product::query()
                ->whereIn('id', collect($data['items'])->pluck('product_id'))
                ->get()
                ->keyBy('id');

            foreach ($data['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                if (! $product) {
                    continue;
                }

                $qty = (int) $item['qty'];
                $unit = round($product->price_cents / 100, 2);
                $lineTotal = round($unit * $qty, 2);
                $subtotal += $lineTotal;

                $lines[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'unit' => $unit,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = min((float) ($data['discount'] ?? 0), $subtotal);

            $deliveryCharge = $setting->mode === 'free'
                ? 0.0
                : (float) ($data['delivery_area'] === 'inside' ? ($setting->inside_charge ?? 0) : ($setting->outside_charge ?? 0));

            $quantities = [];
            foreach ($lines as $line) {
                $quantities[$line['product']->id] = ($quantities[$line['product']->id] ?? 0) + $line['qty'];
            }

            // "Maintain Stock" (Shop Setting) — same rule as the storefront.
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

            // VAT from the admin VAT % setting, on the after-discount amount.
            $vat = $setting->vatAmountFor($subtotal - $discount);

            $order = Order::query()->create([
                'order_number' => 'TMP-'.uniqid(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'address' => $data['address'],
                'ip_address' => $request->ip(),
                'status' => 'pending',
                'channel' => $data['channel'],
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'delivery_area' => $data['delivery_area'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat' => $vat,
                'vat_rate' => $setting->vatRate() > 0 ? $setting->vatRate() : null,
                'delivery_charge' => $deliveryCharge,
                'total' => $subtotal - $discount + $vat + $deliveryCharge,
                'internal_note' => $data['internal_note'] ?? null,
            ]);

            $order->update([
                'order_number' => 'VV-'.(100000 + $order->id),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_title' => $line['product']->title,
                    'quantity' => $line['qty'],
                    'unit_price' => $line['unit'],
                    'line_total' => $line['line_total'],
                ]);
            }

            foreach ($quantities as $productId => $qty) {
                $products->get($productId)?->recordSale($qty, (bool) $setting->maintain_stock);
            }

            return $order;
        });

        // POS orders trigger the same Telegram new-order alert as the storefront.
        $telegram->notifyNewOrder($order);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', "Order #{$order->order_number} created.");
    }

    public function show(Order $order): View
    {
        $order->load('items.product');

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::statuses(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        if ($request->has('status')) {
            $data = $request->validate([
                'status' => ['required', Rule::in(array_keys(Order::statuses()))],
            ]);

            $order->update($data);

            return back()->with('status', "Order #{$order->order_number} status updated to {$order->statusLabel()}.");
        }

        $data = $request->validate([
            'channel' => ['required', 'string', Rule::in(['Website', 'Facebook', 'WhatsApp', 'Phone', 'Walk-in'])],
            'internal_note' => ['nullable', 'string'],
        ]);

        $order->update($data);

        return back()->with('status', 'Channel & note saved.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $number = $order->order_number;
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Order #{$number} deleted.");
    }
}
