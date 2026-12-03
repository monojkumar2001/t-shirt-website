@extends('layouts.admin')

@section('title', 'Order #'.$order->order_number)
@section('heading', 'Order #'.$order->order_number)
@section('subheading', $order->created_at->format('d M Y, h:i A').' · '.$order->items->count().' item(s)')

@section('content')
    <div class="toolbar">
        <a class="btn btn-ghost" href="{{ route('admin.orders.index') }}" style="background:#fff;">← Orders</a>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" style="display:flex;gap:.5rem;align-items:center;">
            @csrf
            @method('PUT')
            <span class="badge">{{ $order->statusLabel() }}</span>
            <span class="badge">{{ $order->channel }}</span>
            <select name="status" style="min-width:180px;">
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Save</button>
        </form>
    </div>

    <div style="display:grid;grid-template-columns:minmax(0,1.6fr) minmax(300px,.8fr);gap:1rem;align-items:start;">
        <div style="display:grid;gap:1rem;">
            <section class="card">
                <div class="card-title">
                    <h2>Products ({{ $order->items->count() }})</h2>
                </div>
                <table>
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Qty</th>
                        <th>Each</th>
                        <th>Line</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($item->product?->cutout_path)
                                    <img class="thumb" src="{{ url($item->product->cutout_path) }}" alt="" style="vertical-align:middle;margin-right:.5rem;">
                                @endif
                                <strong>{{ $item->product_title }}</strong>
                            </td>
                            <td>{{ $item->variant ?: '—' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ \App\Models\Order::formatRupees($item->unit_price) }}</td>
                            <td>{{ \App\Models\Order::formatRupees($item->line_total) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </section>

            <section class="card form-section">
                <h2 style="margin:0 0 1rem;font-size:1rem;">Customer &amp; delivery</h2>
                <div class="grid-2">
                    <div class="field">
                        <label>Name</label>
                        <div><strong>{{ $order->customer_name }}</strong></div>
                    </div>
                    <div class="field">
                        <label>Phone</label>
                        <div>{{ $order->phone }}</div>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <div>{{ $order->email ?: '—' }}</div>
                    </div>
                    <div class="field">
                        <label>IP</label>
                        <div>{{ $order->ip_address ?: '—' }}</div>
                    </div>
                </div>
                <div class="field" style="margin-top:1rem;">
                    <label>Address</label>
                    <div>{{ $order->address }}</div>
                </div>

                <hr style="border:0;border-top:1px solid var(--line);margin:1.2rem 0;">

                <h2 style="margin:0 0 1rem;font-size:1rem;">Order notes &amp; references</h2>
                <div class="grid-2">
                    <div class="field">
                        <label>Payment status</label>
                        <div><span class="badge">{{ ucfirst($order->payment_status) }}</span></div>
                    </div>
                    <div class="field">
                        <label>Payment method</label>
                        <div>{{ $order->payment_method }}</div>
                    </div>
                </div>
            </section>

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card form-section">
                @csrf
                @method('PUT')
                <h2 style="margin:0 0 .3rem;font-size:1rem;">Channel &amp; note</h2>
                <p class="help" style="margin:0 0 1rem;">Internal only — customers never see this.</p>

                <div class="field">
                    <label for="channel">Order channel</label>
                    <select id="channel" name="channel">
                        @foreach (['Website', 'Facebook', 'WhatsApp', 'Phone', 'Walk-in'] as $channel)
                            <option value="{{ $channel }}" @selected($order->channel === $channel)>{{ $channel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field" style="margin-top:.9rem;">
                    <label for="internal_note">Internal note</label>
                    <textarea id="internal_note" name="internal_note" placeholder="e.g. Customer messaged on WhatsApp — wants evening delivery">{{ $order->internal_note }}</textarea>
                </div>

                <div class="delivery-actions">
                    <button class="btn" type="submit">Save channel &amp; note</button>
                </div>
            </form>
        </div>

        <div style="display:grid;gap:1rem;">
            <section class="card form-section">
                <div class="field">
                    <label>Order total</label>
                    <div style="font-size:1.7rem;font-weight:800;">{{ $order->formattedTotal() }}</div>
                    <div class="help">Collect on delivery ({{ $order->payment_method }})</div>
                </div>

                <hr style="border:0;border-top:1px solid var(--line);">

                <div style="display:grid;gap:.55rem;">
                    <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Subtotal</span><strong>{{ \App\Models\Order::formatRupees($order->subtotal) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">After discount</span><strong>{{ \App\Models\Order::formatRupees((float) $order->subtotal - (float) $order->discount) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Delivery</span><strong>{{ \App\Models\Order::formatRupees($order->delivery_charge) }}</strong></div>
                    @if ((float) ($order->vat ?? 0) > 0)
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">VAT{{ $order->vat_rate ? ' (' . rtrim(rtrim(number_format((float) $order->vat_rate, 2), '0'), '.') . '%)' : '' }}</span><strong>{{ \App\Models\Order::formatRupees($order->vat) }}</strong></div>
                    @endif
                    @if ((float) $order->discount > 0)
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Discount</span><strong style="color:#dc2626;">−{{ \App\Models\Order::formatRupees($order->discount) }}</strong></div>
                    @endif
                </div>
            </section>

            <section class="card form-section">
                <div style="display:grid;gap:.6rem;">
                    <a class="btn btn-ghost" href="{{ route('admin.orders.invoice.pdf', $order) }}" style="justify-content:center;background:#fff;">Download invoice (PDF)</a>
                    <a href="{{ route('invoice.public', $order->order_number) }}" target="_blank" rel="noreferrer" style="font-size:.82rem;color:#6d28d9;font-weight:600;text-align:center;">Customer invoice link ↗</a>

                    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="js-delete-form" data-delete-title="Delete this order?" data-delete-text="Order #{{ $order->order_number }} will be deleted. This cannot be undone.">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit" style="width:100%;justify-content:center;">Delete order</button>
                    </form>
                    <p class="help" style="margin:0;">Prefer Delete over Cancel for duplicate same-product orders — Cancel hurts customer risk score.</p>
                </div>
            </section>
        </div>
    </div>
@endsection
