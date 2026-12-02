@extends('layouts.admin')

@section('title', 'Orders')
@section('heading', 'Order List')
@section('subheading', 'Search, filter and manage all orders')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.orders.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search orders…" style="min-width:240px;">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <a class="btn" href="{{ route('admin.orders.create') }}">Create POS order</a>
    </div>

    <div style="display:flex;gap:.45rem;flex-wrap:wrap;margin-bottom:1rem;">
        <a href="{{ route('admin.orders.index', array_filter(['q' => request('q')])) }}"
           class="btn btn-sm {{ request('status') ? 'btn-ghost' : '' }}"
           @if (request('status')) style="background:#fff;" @endif>
            All {{ $totalOrders }}
        </a>
        @foreach ($statuses as $key => $label)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => request('q')])) }}"
               class="btn btn-sm {{ request('status') === $key ? '' : 'btn-ghost' }}"
               @if (request('status') !== $key) style="background:#fff;" @endif>
                {{ $label }} {{ (int) ($statusCounts[$key] ?? 0) }}
            </a>
        @endforeach
    </div>

    <div class="card">
        @if ($orders->isEmpty())
            <div class="empty">No orders found. Click "Create POS order" to create your first order.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th><input type="checkbox" aria-label="Select all orders"></th>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Channel</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td><input type="checkbox" aria-label="Select order {{ $order->order_number }}"></td>
                        <td>{{ $orders->firstItem() + $loop->index }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" style="color:#6d28d9;font-weight:700;">#{{ $order->order_number }}</a></td>
                        <td><strong>{{ $order->customer_name }}</strong></td>
                        <td>{{ $order->phone }}</td>
                        <td style="max-width:280px;">{{ \Illuminate\Support\Str::limit($order->address, 45) }}</td>
                        <td>{{ \App\Models\Order::formatRupees($order->total) }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td><span class="badge">{{ $order->channel }}</span></td>
                        <td>
                            <span class="badge {{ in_array($order->status, ['delivered'], true) ? 'badge-ok' : ($order->status === 'cancelled' ? 'badge-off' : '') }}">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.orders.show', $order) }}" title="View order" aria-label="View order">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="js-delete-form" data-delete-title="Delete this order?" data-delete-text="Order #{{ $order->order_number }} will be deleted. This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="actions" style="margin-top:1rem;align-items:center;">
                <span class="badge">Show {{ $orders->perPage() }} · {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders</span>
                @if ($orders->onFirstPage())
                    <span class="btn btn-ghost btn-sm" style="opacity:.5;">Prev</span>
                @else
                    <a class="btn btn-ghost btn-sm" href="{{ $orders->previousPageUrl() }}">Prev</a>
                @endif
                <span class="badge">{{ $orders->currentPage() }}</span>
                @if ($orders->hasMorePages())
                    <a class="btn btn-ghost btn-sm" href="{{ $orders->nextPageUrl() }}">Next</a>
                @else
                    <span class="btn btn-ghost btn-sm" style="opacity:.5;">Next</span>
                @endif
            </div>
        @endif
    </div>
@endsection
