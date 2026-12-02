@extends('layouts.admin')

@section('title', 'Districts')
@section('heading', 'Districts')
@section('subheading', 'Create, edit and delete districts by state')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.districts.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search districts…" style="min-width:220px;">
            <select name="country" style="min-width:170px;">
                <option value="">All countries</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) request('country') === (string) $country->id)>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>
            <select name="state" style="min-width:190px;">
                <option value="">All states</option>
                @foreach ($states as $state)
                    <option value="{{ $state->id }}" @selected((string) request('state') === (string) $state->id)>
                        {{ $state->name }}{{ $state->country ? ' — '.$state->country->name : '' }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-ghost" type="submit">Filter</button>
        </form>
        <a class="btn" href="{{ route('admin.districts.create') }}">Add district</a>
    </div>

    <div class="card">
        @if ($districts->isEmpty())
            <div class="empty">No districts found. Click "Add district" to create your first one.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>State</th>
                    <th>Country</th>
                    <th>Slug</th>
                    <th>Code</th>
                    <th>Sort order</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($districts as $district)
                    <tr>
                        <td><strong>{{ $district->name }}</strong></td>
                        <td><span class="badge">{{ $district->state?->name ?: '—' }}</span></td>
                        <td>{{ $district->state?->country?->name ?: '—' }}</td>
                        <td><span class="badge">{{ $district->slug }}</span></td>
                        <td>{{ $district->code ?: '—' }}</td>
                        <td>{{ $district->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.districts.edit', $district) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.districts.destroy', $district) }}" class="js-delete-form" data-delete-title="Delete this district?" data-delete-text="&quot;{{ $district->name }}&quot; will be deleted. This cannot be undone.">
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
