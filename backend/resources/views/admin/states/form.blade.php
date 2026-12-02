@extends('layouts.admin')

@section('title', $state->exists ? 'Edit state' : 'Add state')
@section('heading', $state->exists ? 'Edit state' : 'Add state')
@section('subheading', $state->exists ? $state->name : 'Create a new state')

@section('content')
    <form class="product-form" method="POST" action="{{ $state->exists ? route('admin.states.update', $state) : route('admin.states.store') }}">
        @csrf
        @if ($state->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            @if ($countries->isEmpty())
                <div class="empty">
                    No countries yet. <a href="{{ route('admin.countries.create') }}" style="color:#1d4fd7;font-weight:650;">Add a country</a> first, then create states under it.
                </div>
            @endif

            <div class="grid-4">
                <div class="field">
                    <label for="country_id">Country <span class="req">*</span></label>
                    <select id="country_id" name="country_id" required @disabled($countries->isEmpty())>
                        <option value="">Select country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected((string) old('country_id', $state->country_id ?? ($state->exists ? null : $defaultCountryId)) === (string) $country->id)>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('country_id')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="name">State name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $state->name) }}" placeholder="e.g. Dhaka" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $state->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="code">Code</label>
                    <input id="code" name="code" value="{{ old('code', $state->code) }}" placeholder="e.g. DH" maxlength="10" style="text-transform:uppercase;">
                    @error('code')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="field" style="max-width:220px;margin-top:1rem;">
                <label for="sort_order">Sort order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $state->sort_order ?? 0) }}">
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $state->exists ? 'Save this state?' : 'Create this state?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.states.index') }}">Cancel</a>
                <button class="btn" type="submit" @disabled($countries->isEmpty())>{{ $state->exists ? 'Save changes' : 'Create state' }}</button>
            </div>
        </div>
    </form>
@endsection
