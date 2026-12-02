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
            <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none">
                <polyline fill="none" stroke="#4f8cff" stroke-width="2" points="0,28 20,22 40,24 60,12 80,16 100,8 120,10"/>
            </svg>
        </div>
        <div class="stat">
            <div class="label">Categories</div>
            <strong>{{ $categoryCount }}</strong>
            <div class="delta delta-up">Clothing · Caps · Shoes · Bags</div>
            <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none">
                <polyline fill="none" stroke="#22c55e" stroke-width="2" points="0,20 20,18 40,22 60,14 80,16 100,12 120,9"/>
            </svg>
        </div>
        <div class="stat">
            <div class="label">In Vitrine</div>
            <strong>{{ $vitrineCount }}</strong>
            <div class="delta delta-up">Shown in 3D room</div>
            <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none">
                <polyline fill="none" stroke="#f59e0b" stroke-width="2" points="0,26 20,24 40,18 60,20 80,12 100,14 120,8"/>
            </svg>
        </div>
        <div class="stat">
            <div class="label">Active</div>
            <strong>{{ $activeCount }}</strong>
            <div class="delta {{ $activeCount >= $productCount ? 'delta-up' : 'delta-down' }}">
                {{ $productCount > 0 ? round(($activeCount / max($productCount, 1)) * 100) : 0 }}% live
            </div>
            <svg class="spark" viewBox="0 0 120 34" preserveAspectRatio="none">
                <polyline fill="none" stroke="#ec4899" stroke-width="2" points="0,16 20,18 40,14 60,20 80,12 100,10 120,14"/>
            </svg>
        </div>
    </div>

    <div class="dash-grid">
        <div class="card">
            <div class="card-title">
                <h2>Order status</h2>
                <span class="badge">Demo chart</span>
            </div>
            <div class="chart-wrap">
                <div class="bars">
                    @foreach ([42, 68, 55, 88, 72, 96] as $i => $h)
                        <div class="bar" style="height: {{ $h }}%;">
                            <span>{{ ['Jan','Feb','Mar','Apr','May','Jun'][$i] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <h2>Catalog mix</h2>
                <span class="badge">By category</span>
            </div>
            <div class="donut-wrap">
                <div class="donut" aria-hidden="true"></div>
                <div class="legend">
                    <div class="legend-item"><span><i class="swatch" style="background:#22c55e"></i>Clothing</span><strong>{{ $recentProducts->where('category.slug', 'clothing')->count() ?: '—' }}</strong></div>
                    <div class="legend-item"><span><i class="swatch" style="background:#4f8cff"></i>Caps / Shoes</span><strong>{{ $categoryCount }}</strong></div>
                    <div class="legend-item"><span><i class="swatch" style="background:#ef4444"></i>Bags</span><strong>{{ $vitrineCount }}</strong></div>
                </div>
            </div>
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
