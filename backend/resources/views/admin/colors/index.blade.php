@extends('layouts.admin')

@section('title', 'Colors')
@section('heading', 'Colors')
@section('subheading', 'Create, edit and delete product colors')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.colors.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search colors…" style="min-width:220px;">
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <a class="btn" href="{{ route('admin.colors.create') }}">Add color</a>
    </div>

    <div class="card">
        @if ($colors->isEmpty())
            <div class="empty">No colors found. Click "Add color" to create your first one.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Color</th>
                    <th>Slug</th>
                    <th>Hex code</th>
                    <th>Products</th>
                    <th>Sort order</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($colors as $color)
                    <tr>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:.55rem;">
                                <span class="pill-dot" style="background:{{ $color->hex_code ?: 'transparent' }};width:22px;height:22px;"></span>
                                <strong>{{ $color->name }}</strong>
                            </span>
                        </td>
                        <td><span class="badge">{{ $color->slug }}</span></td>
                        <td>{{ $color->hex_code ?: '—' }}</td>
                        <td>{{ $color->products_count }}</td>
                        <td>{{ $color->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.colors.edit', $color) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.colors.destroy', $color) }}" class="js-delete-form" data-delete-title="Delete this color?" data-delete-text="&quot;{{ $color->name }}&quot; will be removed from all products. This cannot be undone.">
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
