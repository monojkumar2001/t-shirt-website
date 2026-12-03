@extends('layouts.admin')

@section('title', $size->exists ? 'Edit size' : 'Add size')
@section('heading', $size->exists ? 'Edit size' : 'Add size')
@section('subheading', $size->exists ? $size->name : 'Create a new product size')

@section('content')
    <form class="product-form" method="POST" action="{{ $size->exists ? route('admin.sizes.update', $size) : route('admin.sizes.store') }}">
        @csrf
        @if ($size->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            <div class="grid-3">
                <div class="field">
                    <label for="name">Size name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $size->name) }}" placeholder="e.g. XXL" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $size->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $size->sort_order ?? 0) }}">
                    <div class="help">Lower numbers appear first in the product form and storefront.</div>
                </div>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $size->exists ? 'Save this size?' : 'Create this size?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.sizes.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $size->exists ? 'Save changes' : 'Create size' }}</button>
            </div>
        </div>
    </form>
@endsection
