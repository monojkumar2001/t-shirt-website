<?php

namespace App\Http\Controllers;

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
        $logoPath = public_path('images/vibesveste-logo.png');
        $shop['logo'] = is_file($logoPath)
            ? str_replace('\\', '/', $logoPath)
            : null;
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
            'delivery_charge' => (float) $order->delivery_charge,
            'pay_amount' => $isPaid ? (float) $order->total : 0,
        ];

        $shop = (object) [
            'logo' => url('images/vibesveste-logo.png'),
            'name' => 'VibesVeste',
            'email' => 'info@vibesveste.com',
            'number' => '+91 00000 00000',
            'address' => 'Kolkata, West Bengal',
            'color' => '#fe6a49',
            'vat_tax' => 0,
            'country' => 2,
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
