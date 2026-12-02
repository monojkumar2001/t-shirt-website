@extends('layouts.admin')

@section('title', 'Brands')
@section('heading', 'Brands')
@section('subheading', 'Create, edit and delete product brands')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.brands.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search brands…" style="min-width:220px;">
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <a class="btn" href="{{ route('admin.brands.create') }}">Add brand</a>
    </div>

    <div class="card">
        @if ($brands->isEmpty())
            <div class="empty">No brands found. Click "Add brand" to create your first one.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Sort order</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($brands as $brand)
                    <tr>
                        <td><strong>{{ $brand->name }}</strong></td>
                        <td><span class="badge">{{ $brand->slug }}</span></td>
                        <td>{{ $brand->products_count }}</td>
                        <td>{{ $brand->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.brands.edit', $brand) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="js-delete-form" data-delete-title="Delete this brand?" data-delete-text="&quot;{{ $brand->name }}&quot; will be deleted. Products using it will keep working without a brand. This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
