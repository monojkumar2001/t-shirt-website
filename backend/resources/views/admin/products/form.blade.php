@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('heading', $product->exists ? 'Edit product' : 'Add product')
@section('subheading', $product->exists ? $product->title : 'Create a catalog item for the Vitrine')

@section('content')
    <div class="card" style="max-width:860px;">
        <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <div class="grid-2">
                <div class="field">
                    <label for="title">Title</label>
                    <input id="title" name="title" value="{{ old('title', $product->title) }}" required>
                    @error('title')<div class="help" style="color:#9b2c2c;">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto from title">
                    @error('slug')<div class="help" style="color:#9b2c2c;">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="kind">Kind / subtitle</label>
                    <input id="kind" name="kind" value="{{ old('kind', $product->kind) }}">
                </div>
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="price">Price (USD)</label>
                    <input id="price" name="price" type="number" min="0" step="0.01"
                           value="{{ old('price', $product->exists ? number_format($product->price_cents / 100, 2, '.', '') : '48.00') }}" required>
                </div>
                <div class="field">
                    <label for="currency">Currency</label>
                    <input id="currency" name="currency" value="{{ old('currency', $product->currency ?: 'INR') }}" maxlength="3" required>
                </div>
            </div>

            <div class="field">
                <label for="cutout_path">Cutout path</label>
                <input id="cutout_path" name="cutout_path" value="{{ old('cutout_path', $product->cutout_path ?: '/cutouts/vs-tee-g1.webp') }}" required>
                <div class="help">Public path under Laravel, e.g. /cutouts/vs-tee-g1.webp</div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="cutout_width">Cutout width</label>
                    <input id="cutout_width" name="cutout_width" type="number" min="1" value="{{ old('cutout_width', $product->cutout_width ?: 600) }}" required>
                </div>
                <div class="field">
                    <label for="cutout_height">Cutout height</label>
                    <input id="cutout_height" name="cutout_height" type="number" min="1" value="{{ old('cutout_height', $product->cutout_height ?: 900) }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?: 0) }}" required>
                </div>
                <div class="field" style="align-content:end;">
                    <label style="display:flex;gap:.5rem;align-items:center;font-weight:600;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                        Active
                    </label>
                    <label style="display:flex;gap:.5rem;align-items:center;font-weight:600;margin-top:.55rem;">
                        <input type="checkbox" name="show_in_vitrine" value="1" @checked(old('show_in_vitrine', $product->show_in_vitrine ?? true))>
                        Show in Vitrine
                    </label>
                </div>
            </div>

            <div class="actions" style="margin-top:.5rem;">
                <button class="btn" type="submit">{{ $product->exists ? 'Save changes' : 'Create product' }}</button>
                <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
