<?php

namespace App\Http\Controllers;

use App\Models\DeliverySetting;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /** Admin invoice (printable HTML view). */
    public function show(Order $order): View
    {
        return $this->renderInvoice($order);
    }

    /** Customer invoice — shareable link, no login needed. */
    public function publicShow(string $orderNumber): View
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return $this->renderInvoice($order);
    }

    /** Admin — direct PDF download (no print dialog). */
    public function download(Order $order): Response
    {
        return $this->renderPdf($order);
    }

    /** Customer — direct PDF download from the shareable invoice link. */
    public function publicDownload(string $orderNumber): Response
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return $this->renderPdf($order);
    }

    private function renderPdf(Order $order): Response
    {
        $order->loadMissing('items.product');

        $data = $this->invoiceData($order);

        // Dompdf cannot fetch the logo over HTTP — give it the local file.
        $shop = (array) $data['shop'];
        $logoFile = $shop['logo_file'] ?? null;
        $shop['logo'] = is_string($logoFile) && is_file($logoFile)
            ? str_replace('\\', '/', $logoFile)
            : null;
        unset($shop['logo_file']);
        $data['shop'] = (object) $shop;

        return Pdf::loadView('invoice.invoice', $data + ['autoPrint' => false])
            ->setPaper('a4')
            ->download('invoice-'.$order->order_number.'.pdf');
    }

    private function renderInvoice(Order $order): View
    {
        $order->loadMissing('items.product');

        return view('invoice.invoice', $this->invoiceData($order) + [
            'autoPrint' => request()->boolean('print'),
        ]);
    }

    /**
     * Adapt our Order/OrderItem models to the shape the invoice
     * template expects ($order, $shop, $order_items).
     */
    private function invoiceData(Order $order): array
    {
        $isPaid = $order->payment_status === 'paid';

        // Shop identity comes from Admin → Shop Setting → Shop Information,
        // so the invoice always shows the shop's real contact details.
        // Empty fields stay empty (the template hides them) instead of
        // falling back to placeholder contact details.
        $setting = DeliverySetting::current();

        $invoiceOrder = (object) [
            'id' => $order->id,
            'order_id' => $order->order_number,
            'created_at' => $order->created_at,
            'name' => $order->customer_name,
            'email' => $order->email,
            'phone' => $order->phone,
            'address' => $order->address,
            'upazila' => '',
            'district' => '',
            'division' => '',
            'payment_method' => $order->payment_method,
            'total_price' => (float) $order->subtotal,
            'discount_price' => (float) $order->discount,
            // VAT actually charged on this order (stored at order time),
            // so the invoice does not change if the rate changes later.
            'vat_amount' => (float) ($order->vat ?? 0),
            'vat_rate' => $order->vat_rate !== null
                ? (float) $order->vat_rate
                : (float) ($setting->vat_percentage ?? 0),
            'delivery_charge' => (float) $order->delivery_charge,
            'pay_amount' => $isPaid ? (float) $order->total : 0,
        ];

        $uploadedLogo = trim((string) ($setting->shop_logo_path ?? ''));
        $logoRelative = $uploadedLogo !== '' && is_file(public_path($uploadedLogo))
            ? $uploadedLogo
            : 'images/vibesveste-logo.png';

        $shop = (object) [
            'logo' => url($logoRelative),
            'logo_file' => public_path($logoRelative),
            'name' => filled($setting->business_name) ? $setting->business_name : 'VibesVeste',
            'email' => filled($setting->shop_email) ? $setting->shop_email : null,
            'number' => filled($setting->shop_phone) ? $setting->shop_phone : null,
            'address' => filled($setting->shop_address) ? $setting->shop_address : null,
            'country' => filled($setting->shop_country) ? $setting->shop_country : 'India',
            'site_url' => $setting->resolvedSiteUrl(),
            'color' => '#fe6a49',
            'vat_tax' => (float) ($setting->vat_percentage ?? 0),
            'currency_symbol' => '₹',
        ];

        $orderItems = $order->items->map(fn ($item) => (object) [
            'product_details' => (object) ['name' => $item->product_title],
            'color' => $item->variant ?: '—',
            'size' => '—',
            'quantity' => $item->quantity,
            'warranty' => $item->product?->warranty ?: '—',
            'price' => (float) $item->unit_price,
        ])->values();

        return [
            'order' => $invoiceOrder,
            'shop' => $shop,
            'order_items' => $orderItems,
        ];
    }
}
