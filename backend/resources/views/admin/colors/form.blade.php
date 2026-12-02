@extends('layouts.admin')

@section('title', $color->exists ? 'Edit color' : 'Add color')
@section('heading', $color->exists ? 'Edit color' : 'Add color')
@section('subheading', $color->exists ? $color->name : 'Create a new product color')

@section('content')
    <form class="product-form" method="POST" action="{{ $color->exists ? route('admin.colors.update', $color) : route('admin.colors.store') }}">
        @csrf
        @if ($color->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            <div class="grid-4">
                <div class="field">
                    <label for="name">Color name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $color->name) }}" placeholder="e.g. Royal Blue" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $color->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="hex_code">Hex code</label>
                    <div style="display:flex;gap:.55rem;align-items:center;">
                        <input id="hex_picker" type="color" value="{{ old('hex_code', $color->hex_code ?: '#000000') }}" style="width:52px;height:44px;padding:2px;cursor:pointer;flex:0 0 auto;">
                        <input id="hex_code" name="hex_code" value="{{ old('hex_code', $color->hex_code) }}" placeholder="#000000" pattern="^#[0-9A-Fa-f]{6}$">
                    </div>
                    @error('hex_code')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $color->sort_order ?? 0) }}">
                </div>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $color->exists ? 'Save this color?' : 'Create this color?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.colors.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $color->exists ? 'Save changes' : 'Create color' }}</button>
            </div>
        </div>
    </form>

    <script>
        var picker = document.getElementById('hex_picker');
        var hexInput = document.getElementById('hex_code');
        picker.addEventListener('input', function () { hexInput.value = picker.value.toUpperCase(); });
        hexInput.addEventListener('input', function () {
            if (/^#[0-9A-Fa-f]{6}$/.test(hexInput.value)) {
                picker.value = hexInput.value;
            }
        });
    </script>
@endsection
