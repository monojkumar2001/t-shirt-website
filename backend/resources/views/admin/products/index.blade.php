@extends('layouts.admin')

@section('title', 'Products')
@section('heading', 'Products')
@section('subheading', 'List, edit, and delete catalog items')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.products.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products…" style="min-width:220px;">
            <select name="category" style="min-width:160px;">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-ghost" type="submit">Filter</button>
        </form>
        <a class="btn" href="{{ route('admin.products.create') }}">Add product</a>
    </div>

    <div class="card">
        @if ($products->isEmpty())
            <div class="empty">No products found.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th></th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Vitrine</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td><img class="thumb" src="{{ url($product->cutout_path) }}" alt=""></td>
                        <td>
                            <strong>{{ $product->title }}</strong>
                            <div class="help">{{ $product->slug }}</div>
                        </td>
                        <td><span class="badge">{{ $product->category?->name }}</span></td>
                        <td>{{ $product->formattedPrice() }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-ok' : 'badge-off' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $product->show_in_vitrine ? 'badge-ok' : 'badge-off' }}">
                                {{ $product->show_in_vitrine ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="js-delete-form" data-delete-title="Delete this product?" data-delete-text="&quot;{{ $product->title }}&quot; will be deleted. This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="actions" style="margin-top:1rem;">
                @if ($products->onFirstPage())
                    <span class="btn btn-ghost btn-sm" style="opacity:.5;">Prev</span>
                @else
                    <a class="btn btn-ghost btn-sm" href="{{ $products->previousPageUrl() }}">Prev</a>
                @endif
                <span class="badge">Page {{ $products->currentPage() }} / {{ $products->lastPage() }}</span>
                @if ($products->hasMorePages())
                    <a class="btn btn-ghost btn-sm" href="{{ $products->nextPageUrl() }}">Next</a>
                @else
                    <span class="btn btn-ghost btn-sm" style="opacity:.5;">Next</span>
                @endif
            </div>
        @endif
    </div>
@endsection
