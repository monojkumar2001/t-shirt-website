@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Store overview')

@section('content')
    <div class="stats" style="margin-bottom:1rem;">
        <div class="stat"><strong>{{ $productCount }}</strong><span>Products</span></div>
        <div class="stat"><strong>{{ $categoryCount }}</strong><span>Categories</span></div>
        <div class="stat"><strong>{{ $vitrineCount }}</strong><span>In Vitrine</span></div>
        <div class="stat"><strong>{{ $activeCount }}</strong><span>Active</span></div>
    </div>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:.8rem;">
            <h2 style="margin:0;font-size:1rem;">Recent products</h2>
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
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($recentProducts as $product)
                    <tr>
                        <td>
                            <img class="thumb" src="{{ url($product->cutout_path) }}" alt="">
                        </td>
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
