@extends('layouts.admin')

@section('title', $country->exists ? 'Edit country' : 'Add country')
@section('heading', $country->exists ? 'Edit country' : 'Add country')
@section('subheading', $country->exists ? $country->name : 'Create a new country')

@section('content')
    <form class="product-form" method="POST" action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
        @csrf
        @if ($country->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            <div class="grid-4">
                <div class="field">
                    <label for="name">Country name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $country->name) }}" placeholder="e.g. Bangladesh" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $country->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="code">Code</label>
                    <input id="code" name="code" value="{{ old('code', $country->code) }}" placeholder="e.g. BD" maxlength="3" style="text-transform:uppercase;">
                    @error('code')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $country->sort_order ?? 0) }}">
                </div>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $country->exists ? 'Save this country?' : 'Create this country?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.countries.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $country->exists ? 'Save changes' : 'Create country' }}</button>
            </div>
        </div>
    </form>
@endsection
