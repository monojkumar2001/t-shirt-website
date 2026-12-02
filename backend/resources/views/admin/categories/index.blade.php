@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')
@section('subheading', 'Create, edit and delete product categories')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.categories.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search categories…" style="min-width:220px;">
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <a class="btn" href="{{ route('admin.categories.create') }}">Add category</a>
    </div>

    <div class="card">
        @if ($categories->isEmpty())
            <div class="empty">No categories found. Click "Add category" to create your first one.</div>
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
                @foreach ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td><span class="badge">{{ $category->slug }}</span></td>
                        <td>{{ $category->products_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="js-delete-form" data-delete-title="Delete this category?" data-delete-text="&quot;{{ $category->name }}&quot; will be deleted. This cannot be undone.">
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
