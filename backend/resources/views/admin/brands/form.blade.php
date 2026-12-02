@extends('layouts.admin')

@section('title', $brand->exists ? 'Edit brand' : 'Add brand')
@section('heading', $brand->exists ? 'Edit brand' : 'Add brand')
@section('subheading', $brand->exists ? $brand->name : 'Create a new product brand')

@section('content')
    <form class="product-form" method="POST" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
        @csrf
        @if ($brand->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            <div class="grid-3">
                <div class="field">
                    <label for="name">Brand name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $brand->name) }}" placeholder="e.g. Nike" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $brand->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $brand->sort_order ?? 0) }}">
                </div>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $brand->exists ? 'Save this brand?' : 'Create this brand?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.brands.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $brand->exists ? 'Save changes' : 'Create brand' }}</button>
            </div>
        </div>
    </form>
@endsection
