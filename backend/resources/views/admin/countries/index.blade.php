@extends('layouts.admin')

@section('title', 'Countries')
@section('heading', 'Countries')
@section('subheading', 'Create, edit and delete countries')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.countries.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search countries…" style="min-width:220px;">
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>
        <a class="btn" href="{{ route('admin.countries.create') }}">Add country</a>
    </div>

    <div class="card">
        @if ($countries->isEmpty())
            <div class="empty">No countries found. Click "Add country" to create your first one.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Code</th>
                    <th>Sort order</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($countries as $country)
                    <tr>
                        <td><strong>{{ $country->name }}</strong></td>
                        <td><span class="badge">{{ $country->slug }}</span></td>
                        <td>{{ $country->code ?: '—' }}</td>
                        <td>{{ $country->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.countries.edit', $country) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.countries.destroy', $country) }}" class="js-delete-form" data-delete-title="Delete this country?" data-delete-text="&quot;{{ $country->name }}&quot; will be deleted. This cannot be undone.">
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
