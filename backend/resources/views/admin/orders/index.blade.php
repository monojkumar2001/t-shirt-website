@extends('layouts.admin')

@section('title', 'Orders')
@section('heading', 'Order List')
@section('subheading', 'Search, filter and manage all orders')

@section('page-head-action')
    <a class="btn" href="{{ route('admin.orders.create') }}" style="flex:0 0 auto;">Create POS order</a>
@endsection

@section('content')
    <style>
        .status-pills { display: flex; gap: .45rem; flex-wrap: wrap; align-items: center; flex: 1 1 auto; min-width: 0; }
        .status-pill { display: inline-flex; align-items: center; flex: 0 0 auto; padding: .28rem .62rem; border-radius: 999px; background: #eef0f4; color: #5f6b7a; font-size: .7rem; font-weight: 600; line-height: 1.2; text-decoration: none; white-space: nowrap; transition: background .15s ease, color .15s ease; }
        .status-pill:hover { background: #e0e4ec; color: #26313f; }
        .status-pill.is-active { background: #7c3aed; color: #fff; }
        .status-pill.is-active:hover { background: #6d28d9; color: #fff; }
    </style>

    <div class="toolbar" style="align-items:flex-start;flex-wrap:nowrap;margin-bottom:1rem;">
        <form id="order-search-form" method="GET" action="{{ route('admin.orders.index') }}" style="flex:0 0 auto;">
            <input id="order-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search orders…" autocomplete="off" style="min-width:210px;">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
        </form>

        <div class="status-pills">
            <a href="{{ route('admin.orders.index', array_filter(['q' => request('q')])) }}"
               class="status-pill {{ request('status') ? '' : 'is-active' }}">
                All {{ $totalOrders }}
            </a>
            @foreach ($statuses as $key => $label)
                <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => request('q')])) }}"
                   class="status-pill {{ request('status') === $key ? 'is-active' : '' }}">
                    {{ $label }} {{ (int) ($statusCounts[$key] ?? 0) }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="card" data-orders-card>
        @if ($orders->isEmpty())
            <div class="empty">No orders found. Click "Create POS order" to create your first order.</div>
        @else
            <style>
                .orders-fit th, .orders-fit td { overflow: hidden; padding-left: .3rem; padding-right: .3rem; }
                .orders-fit .badge { font-size: .68rem; }
                .orders-fit .btn-sm { padding: .32rem .5rem; }
            </style>
            <div style="overflow-x:auto;">
            <table class="orders-fit" style="table-layout:fixed;width:100%;min-width:640px;font-size:.82rem;">
                <colgroup>
                    <col style="width:3%"><col style="width:3%"><col style="width:11%"><col style="width:12%">
                    <col style="width:11%"><col style="width:12%"><col style="width:7%"><col style="width:10%">
                    <col style="width:8%"><col style="width:9%"><col style="width:14%">
                </colgroup>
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
                        <td style="white-space:nowrap;"><a href="{{ route('admin.orders.show', $order) }}" style="color:#6d28d9;font-weight:700;">#{{ $order->order_number }}</a></td>
                        <td style="white-space:nowrap;text-overflow:ellipsis;" title="{{ $order->customer_name }}"><strong>{{ $order->customer_name }}</strong></td>
                        <td style="white-space:nowrap;">{{ $order->phone }}</td>
                        <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $order->address }}">{{ $order->address }}</td>
                        <td style="white-space:nowrap;">{{ \App\Models\Order::formatRupees($order->total) }}</td>
                        <td style="white-space:nowrap;">{{ $order->created_at->format('d/m/Y') }}</td>
                        <td><span class="badge">{{ $order->channel }}</span></td>
                        <td>
                            <span class="badge {{ in_array($order->status, ['delivered'], true) ? 'badge-ok' : ($order->status === 'cancelled' ? 'badge-off' : '') }}">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>
                        <td class="actions" style="flex-wrap:nowrap;white-space:nowrap;">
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
            </div>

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

    <script>
        (function () {
            var form = document.getElementById('order-search-form');
            var input = document.getElementById('order-search');
            var card = document.querySelector('[data-orders-card]');
            if (!form || !input || !card) return;

            var timer = null;
            var controller = null;

            function syncPillLinks(q) {
                document.querySelectorAll('.status-pill').forEach(function (pill) {
                    var url = new URL(pill.href, window.location.origin);
                    if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
                    pill.href = url.toString();
                });
            }

            function runSearch() {
                var q = input.value.trim();
                var url = new URL(form.action, window.location.origin);
                new FormData(form).forEach(function (value, key) {
                    if (String(value).trim() !== '') url.searchParams.set(key, value);
                });
                if (!q) url.searchParams.delete('q');

                // Status filter links + address bar follow the live query
                syncPillLinks(q);
                window.history.replaceState({}, '', url.toString());

                if (controller) controller.abort();
                controller = new AbortController();
                card.style.opacity = '.55';

                fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller.signal
                })
                    .then(function (res) { return res.text(); })
                    .then(function (html) {
                        var next = new DOMParser().parseFromString(html, 'text/html').querySelector('[data-orders-card]');
                        if (next) card.replaceWith(next);
                        card = document.querySelector('[data-orders-card]');
                        card.style.opacity = '';
                    })
                    .catch(function (err) {
                        if (err.name !== 'AbortError') card.style.opacity = '';
                    });
            }

            // Type korlei auto search — Search button-e click lagbe na
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(runSearch, 350);
            });
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                clearTimeout(timer);
                runSearch();
            });
        })();
    </script>
@endsection
