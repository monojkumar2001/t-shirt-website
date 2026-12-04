@extends('layouts.admin')

@section('title', 'Sizes')
@section('heading', 'Sizes')
@section('subheading', 'Create, edit and delete product sizes')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.sizes.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search sizes…" style="min-width:220px;">
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <a class="btn" href="{{ route('admin.sizes.create') }}">Add size</a>
    </div>

    <div class="card">
        @if ($sizes->isEmpty())
            <div class="empty">No sizes found. Click "Add size" to create your first one.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Size</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Sort order</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sizes as $size)
                    <tr>
                        <td><strong>{{ $size->name }}</strong></td>
                        <td><span class="badge">{{ $size->slug }}</span></td>
                        <td>{{ $size->products_count }}</td>
                        <td>{{ $size->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.sizes.edit', $size) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.sizes.destroy', $size) }}" class="js-delete-form" data-delete-title="Delete this size?" data-delete-text="&quot;{{ $size->name }}&quot; will be removed from all products. This cannot be undone.">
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
