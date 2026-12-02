@extends('layouts.admin')

@section('title', $category->exists ? 'Edit category' : 'Add category')
@section('heading', $category->exists ? 'Edit category' : 'Add category')
@section('subheading', $category->exists ? $category->name : 'Create a new product category')

@section('content')
    <form class="product-form" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            <div class="grid-3">
                <div class="field">
                    <label for="name">Category name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="e.g. Clothing" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $category->exists ? 'Save this category?' : 'Create this category?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $category->exists ? 'Save changes' : 'Create category' }}</button>
            </div>
        </div>
    </form>
@endsection
