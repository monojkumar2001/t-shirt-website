@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Store overview and catalog pulse')

@section('content')
    <div class="stats">
        <div class="stat">
            <div class="label">Total products</div>
            <strong>{{ $productCount }}</strong>
            <div class="delta delta-up">+ catalog ready</div>
        </div>
        <div class="stat">
            <div class="label">Categories</div>
            <strong>{{ $categoryCount }}</strong>
            <div class="delta delta-up">{{ $categoryNames ?: 'No categories yet' }}</div>
        </div>
        <div class="stat">
            <div class="label">In Vitrine</div>
            <strong>{{ $vitrineCount }}</strong>
            <div class="delta delta-up">Shown in 3D room</div>
        </div>
        <div class="stat">
            <div class="label">Active</div>
            <strong>{{ $activeCount }}</strong>
            <div class="delta {{ $activeCount >= $productCount ? 'delta-up' : 'delta-down' }}">
                {{ $productCount > 0 ? round(($activeCount / max($productCount, 1)) * 100) : 0 }}% live
            </div>
        </div>
    </div>

    <div class="dash-grid">
        <div class="card">
            <div class="card-title">
                <h2>Orders — last 6 months</h2>
                <span class="badge">{{ $totalOrders }} total</span>
            </div>
            <div class="chart-wrap">
                <div class="bars">
                    @foreach ($monthlyOrders as $month)
                        <div class="bar" style="height: {{ $month['count'] > 0 ? max(8, round($month['count'] / $maxMonthly * 100)) : 4 }}%;"
                             title="{{ $month['count'] }} orders in {{ $month['label'] }}">
                            <b style="position:absolute;left:50%;top:-1.3rem;transform:translateX(-50%);font-size:.75rem;color:#17233b;">{{ $month['count'] }}</b>
                            <span>{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                @if ($totalOrders === 0)
                    <p class="help" style="margin-top:1.8rem;">No orders yet — this chart fills in as orders come in.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <h2>Catalog mix</h2>
                <span class="badge">By category</span>
            </div>
            @if (collect($categoryMix)->sum('count') > 0)
                @php
                    $segments = [];
                    $cursor = 0.0;
                    foreach ($categoryMix as $slice) {
                        if ($slice['count'] <= 0) {
                            continue;
                        }
                        $segments[] = $slice['color'].' '.$cursor.'% '.($cursor + $slice['percent']).'%';
                        $cursor += $slice['percent'];
                    }
                @endphp
                <div class="donut-wrap">
                    <div class="donut" aria-hidden="true" style="background: conic-gradient({{ implode(', ', $segments) }});"></div>
                    <div class="legend">
                        @foreach ($categoryMix as $slice)
                            <div class="legend-item"><span><i class="swatch" style="background:{{ $slice['color'] }}"></i>{{ $slice['name'] }}</span><strong>{{ $slice['count'] }} · {{ rtrim(rtrim(number_format($slice['percent'], 1), '0'), '.') }}%</strong></div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="empty">No products yet — add products to see the catalog mix.</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-title">
            <h2>Recent products</h2>
            <a class="btn btn-sm" href="{{ route('admin.products.create') }}">Add product</a>
        </div>

        @if ($recentProducts->isEmpty())
            <div class="empty">No products yet.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th></th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($recentProducts as $product)
                    <tr>
                        <td><img class="thumb" src="{{ url($product->cutout_path) }}" alt=""></td>
                        <td>{{ $product->title }}</td>
                        <td><span class="badge">{{ $product->category?->name }}</span></td>
                        <td>{{ $product->formattedPrice() }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
