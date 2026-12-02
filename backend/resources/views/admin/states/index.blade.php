@extends('layouts.admin')

@section('title', 'States')
@section('heading', 'States')
@section('subheading', 'Create, edit and delete states by country')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.states.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search states…" style="min-width:220px;">
            <select name="country" style="min-width:170px;">
                <option value="">All countries</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) request('country') === (string) $country->id)>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-ghost" type="submit">Filter</button>
        </form>
        <a class="btn" href="{{ route('admin.states.create') }}">Add state</a>
    </div>

    <div class="card">
        @if ($states->isEmpty())
            <div class="empty">No states found. Click "Add state" to create your first one.</div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Country</th>
                    <th>Slug</th>
                    <th>Code</th>
                    <th>Sort order</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($states as $state)
                    <tr>
                        <td><strong>{{ $state->name }}</strong></td>
                        <td><span class="badge">{{ $state->country?->name ?: '—' }}</span></td>
                        <td><span class="badge">{{ $state->slug }}</span></td>
                        <td>{{ $state->code ?: '—' }}</td>
                        <td>{{ $state->sort_order }}</td>
                        <td class="actions">
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.states.edit', $state) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.states.destroy', $state) }}" class="js-delete-form" data-delete-title="Delete this state?" data-delete-text="&quot;{{ $state->name }}&quot; will be deleted. This cannot be undone.">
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
