@extends('layouts.admin')

@section('title', $district->exists ? 'Edit district' : 'Add district')
@section('heading', $district->exists ? 'Edit district' : 'Add district')
@section('subheading', $district->exists ? $district->name : 'Create a new district')

@section('content')
    @php
        $selectedCountryId = old('country_id', $district->state?->country_id ?? $defaultCountryId);
    @endphp

    <form class="product-form" method="POST" action="{{ $district->exists ? route('admin.districts.update', $district) : route('admin.districts.store') }}">
        @csrf
        @if ($district->exists)
            @method('PUT')
        @endif

        <section class="card form-section">
            @if ($countries->isEmpty())
                <div class="empty">
                    No countries yet. <a href="{{ route('admin.countries.create') }}" style="color:#1d4fd7;font-weight:650;">Add a country</a> first, then create districts under it.
                </div>
            @elseif ($states->isEmpty())
                <div class="empty">
                    No states yet. <a href="{{ route('admin.states.create') }}" style="color:#1d4fd7;font-weight:650;">Add a state</a> first, then create districts under it.
                </div>
            @endif

            <div class="grid-4">
                <div class="field">
                    <label for="country_id">Country <span class="req">*</span></label>
                    <select id="country_id" name="country_id" required @disabled($countries->isEmpty())>
                        <option value="">Select country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected((string) $selectedCountryId === (string) $country->id)>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('country_id')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="state_id">State <span class="req">*</span></label>
                    <select id="state_id" name="state_id" required @disabled($states->isEmpty())>
                        <option value="">Select state</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->id }}" data-country-id="{{ $state->country_id }}" @selected((string) old('state_id', $district->state_id) === (string) $state->id)>
                                {{ $state->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('state_id')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="name">District name <span class="req">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $district->name) }}" placeholder="e.g. Kolkata" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $district->slug) }}" placeholder="auto from name">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="code">Code</label>
                    <input id="code" name="code" value="{{ old('code', $district->code) }}" placeholder="e.g. KOL" maxlength="10" style="text-transform:uppercase;">
                    @error('code')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $district->sort_order ?? 0) }}">
                </div>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $district->exists ? 'Save this district?' : 'Create this district?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.districts.index') }}">Cancel</a>
                <button class="btn" type="submit" @disabled($countries->isEmpty() || $states->isEmpty())>{{ $district->exists ? 'Save changes' : 'Create district' }}</button>
            </div>
        </div>
    </form>

    <script>
        (function () {
            var countrySelect = document.getElementById('country_id');
            var stateSelect = document.getElementById('state_id');
            if (!countrySelect || !stateSelect) return;

            function filterStates() {
                var countryId = countrySelect.value;
                var selectedHidden = false;

                stateSelect.querySelectorAll('option[data-country-id]').forEach(function (option) {
                    var matches = !countryId || option.getAttribute('data-country-id') === countryId;
                    option.hidden = !matches;
                    option.disabled = !matches;
                    if (!matches && option.selected) selectedHidden = true;
                });

                if (selectedHidden) {
                    stateSelect.value = '';
                }
            }

            countrySelect.addEventListener('change', filterStates);
            filterStates();
        })();
    </script>
@endsection
