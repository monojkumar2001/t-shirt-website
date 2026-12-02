@extends('layouts.admin')

@section('title', 'Shop Setting')
@section('heading', 'Shop Setting')
@section('subheading', 'Set your delivery policy as per your business')

@section('content')
    <form id="delivery-form" method="POST" action="{{ route('admin.settings.shop-setting.update') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="mode" id="delivery-mode" value="{{ old('mode', $setting->mode) }}">

      <div class="settings-layout">
        {{-- Second sidebar: Shop Settings --}}
        <aside class="settings-sidebar" aria-label="Shop Settings">
            <div class="settings-sidebar-head">
                <span class="settings-sidebar-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10v10h16V10M3 6l1.5-3h15L21 6l-1 4H4L3 6Z"/><path d="M9 20v-6h6v6"/></svg>
                </span>
                <div>
                    <strong>Shop Settings</strong>
                    <span>Manage your shop</span>
                </div>
            </div>

            <nav class="settings-nav">
                <span class="settings-nav-label">General</span>
                <a class="settings-nav-link" href="#" data-settings-placeholder>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10v10h16V10M3 6l1.5-3h15L21 6l-1 4H4L3 6Z"/><path d="M9 20v-6h6v6"/></svg>
                    Shop Information
                </a>
                <a class="settings-nav-link is-active" href="{{ route('admin.settings.shop-setting') }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>
                    Delivery Charges
                </a>

                <span class="settings-nav-label">Payments &amp; Orders</span>
                <a class="settings-nav-link" href="#" data-settings-placeholder>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                    Payment Settings
                </a>
                <a class="settings-nav-link" href="#" data-settings-placeholder>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 8h15l-1.5 9h-12L6 8Z"/><path d="M6 8a6 6 0 0 1 12 0"/></svg>
                    Checkout Settings
                </a>
                <a class="settings-nav-link" href="#" data-settings-placeholder>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h7l4 4v14H7V3Z"/><path d="M14 3v4h4M10 12h5M10 16h5"/></svg>
                    Invoice Settings
                </a>
                <a class="settings-nav-link" href="#" data-settings-placeholder>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9a6 6 0 1 1 12 0c0 7 3 7 3 7H3s3 0 3-7Zm6 11a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Z"/></svg>
                    Notifications
                </a>
            </nav>

            <div class="settings-sidebar-note">
                <strong>Delivery policy</strong>
                Set inside / outside Dhaka charges, district-wise charges, or make delivery free.
            </div>
        </aside>

        <div class="settings-main">
        @if ($errors->any())
            <div class="flash-error">{{ $errors->first() }}</div>
        @endif

        {{-- Mode selector --}}
        <div class="delivery-tabs" role="tablist" aria-label="Delivery mode">
            <button class="delivery-tab {{ $setting->mode === 'regular' ? 'is-active' : '' }}" type="button" role="tab" aria-selected="{{ $setting->mode === 'regular' ? 'true' : 'false' }}" data-delivery-tab data-mode="regular">
                <span class="delivery-tab-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>
                </span>
                Regular Delivery
            </button>
            <button class="delivery-tab {{ $setting->mode === 'specific' ? 'is-active' : '' }}" type="button" role="tab" aria-selected="{{ $setting->mode === 'specific' ? 'true' : 'false' }}" data-delivery-tab data-mode="specific">
                <span class="delivery-tab-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                Specific Delivery
            </button>
            <button class="delivery-tab {{ $setting->mode === 'free' ? 'is-active' : '' }}" type="button" role="tab" aria-selected="{{ $setting->mode === 'free' ? 'true' : 'false' }}" data-delivery-tab data-mode="free">
                <span class="delivery-tab-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 12v9H4v-9M2 7h20v5H2zM12 21V7M12 7s-1.5-4-4-4-2.5 4 1 4h3ZM12 7s1.5-4 4-4 2.5 4-1 4h-3Z"/></svg>
                </span>
                Free Delivery
            </button>
        </div>

        {{-- Regular Delivery --}}
        <section class="card delivery-panel" data-delivery-panel="regular" @if ($setting->mode !== 'regular') hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-regular">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>
                </span>
                <div>
                    <h2>Regular Delivery</h2>
                    <p>Inside &amp; outside Dhaka charges</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="grid-2">
                    <div class="field">
                        <label for="inside_dhaka">Inside Kolkata (₹)</label>
                        <input id="inside_dhaka" name="inside_dhaka" type="number" min="0" step="0.01" value="{{ old('inside_dhaka', $setting->inside_charge) }}">
                    </div>
                    <div class="field">
                        <label for="outside_dhaka">Outside Dhaka (₹)</label>
                        <input id="outside_dhaka" name="outside_dhaka" type="number" min="0" step="0.01" value="{{ old('outside_dhaka', $setting->outside_charge) }}">
                    </div>
                </div>

                <div class="field">
                    <label for="free_above">Free delivery above (₹) <span class="help">(optional)</span></label>
                    <input id="free_above" name="free_above" type="number" min="0" step="0.01" value="{{ old('free_above', $setting->free_above) }}" placeholder="999">
                </div>

                <div class="field">
                    <label for="note_regular">Delivery Process Note</label>
                    <textarea id="note_regular" name="note_regular" placeholder="{{ $notePlaceholder }}">{{ old('note_regular', $setting->note) }}</textarea>
                </div>

                <div class="delivery-actions">
                    <button class="btn-delivery-save" type="submit">Save Delivery Settings</button>
                </div>
            </div>
        </section>

        {{-- Specific Delivery --}}
        <section class="card delivery-panel" data-delivery-panel="specific" @if ($setting->mode !== 'specific') hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-specific">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <div>
                    <h2>Specific Delivery</h2>
                    <p>Per-district delivery charges</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="field">
                    <label for="default_charge">Default Charge (₹)</label>
                    <input id="default_charge" name="default_charge" type="number" min="0" step="0.01" value="{{ old('default_charge', $setting->default_charge) }}">
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label for="delivery_country">Country</label>
                        <select id="delivery_country" name="country_id">
                            <option value="">Select country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" @selected((string) old('country_id', $selectedCountryId) === (string) $country->id)>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="delivery_state">State</label>
                        <select id="delivery_state" name="state_id">
                            <option value="">Select state</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}" data-country-id="{{ $state->country_id }}" @selected((string) old('state_id', $selectedStateId) === (string) $state->id)>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label>District-wise Charges</label>
                    <div id="district-rows">
                        @forelse ($districtCharges as $districtCharge)
                            <div class="district-row">
                                <select name="districts[]" aria-label="District">
                                    <option value="">Select district</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" data-state-id="{{ $district->state_id }}" data-country-id="{{ $district->state?->country_id }}" @selected($districtCharge->district_id === $district->id)>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input name="district_charges[]" type="number" min="0" step="0.01" placeholder="Charge" aria-label="District charge" value="{{ $districtCharge->charge }}">
                                <button class="district-remove" type="button" aria-label="Remove district">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @empty
                            <div class="district-row">
                                <select name="districts[]" aria-label="District">
                                    <option value="">Select district</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" data-state-id="{{ $district->state_id }}" data-country-id="{{ $district->state?->country_id }}">
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input name="district_charges[]" type="number" min="0" step="0.01" placeholder="Charge" aria-label="District charge">
                                <button class="district-remove" type="button" aria-label="Remove district">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endforelse
                    </div>
                    <div>
                        <button class="add-district" type="button" id="add-district">+&nbsp; Add district</button>
                    </div>
                </div>

                <div class="field">
                    <label for="note_specific">Delivery Process Note</label>
                    <textarea id="note_specific" name="note_specific" placeholder="{{ $notePlaceholder }}">{{ old('note_specific', $setting->note) }}</textarea>
                </div>

                <div class="delivery-actions">
                    <button class="btn-delivery-save" type="submit">Save Delivery Settings</button>
                </div>
            </div>
        </section>

        {{-- Free Delivery --}}
        <section class="card delivery-panel" data-delivery-panel="free" @if ($setting->mode !== 'free') hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-free">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 12v9H4v-9M2 7h20v5H2zM12 21V7M12 7s-1.5-4-4-4-2.5 4 1 4h3ZM12 7s1.5-4 4-4 2.5 4-1 4h-3Z"/></svg>
                </span>
                <div>
                    <h2>Free Delivery</h2>
                    <p>No delivery charge</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="free-empty">
                    <span class="free-empty-icon">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 12v9H4v-9M2 7h20v5H2zM12 21V7M12 7s-1.5-4-4-4-2.5 4 1 4h3ZM12 7s1.5-4 4-4 2.5 4-1 4h-3Z"/></svg>
                    </span>
                    <h3>Free Delivery Enabled</h3>
                    <p>No delivery charge on any order</p>
                </div>

                <hr class="delivery-divider">

                <div class="field">
                    <label for="note_free">Delivery Process Note</label>
                    <textarea id="note_free" name="note_free" placeholder="{{ $notePlaceholder }}">{{ old('note_free', $setting->note) }}</textarea>
                </div>

                <div class="delivery-actions">
                    <button class="btn-delivery-save" type="submit">Save Delivery Settings</button>
                </div>
            </div>
        </section>

        <div class="delivery-preview-note" id="delivery-preview-note" hidden>
            This settings section is not available yet.
        </div>
        </div>
      </div>
    </form>

    <script>
        (function () {
            var tabs = document.querySelectorAll('[data-delivery-tab]');
            var panels = document.querySelectorAll('[data-delivery-panel]');
            var modeInput = document.getElementById('delivery-mode');

            function setMode(mode) {
                if (modeInput) modeInput.value = mode;
                tabs.forEach(function (tab) {
                    var active = tab.dataset.mode === mode;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panels.forEach(function (panel) {
                    panel.hidden = panel.dataset.deliveryPanel !== mode;
                });
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    setMode(tab.dataset.mode);
                });
            });

            if (modeInput && modeInput.value) {
                setMode(modeInput.value);
            }

            var countrySelect = document.getElementById('delivery_country');
            var stateSelect = document.getElementById('delivery_state');
            var rows = document.getElementById('district-rows');
            var addButton = document.getElementById('add-district');

            function filterStates() {
                if (!countrySelect || !stateSelect) return;
                var countryId = countrySelect.value;
                var selectedHidden = false;

                stateSelect.querySelectorAll('option[data-country-id]').forEach(function (option) {
                    var matches = !countryId || option.getAttribute('data-country-id') === countryId;
                    option.hidden = !matches;
                    option.disabled = !matches;
                    if (!matches && option.selected) selectedHidden = true;
                });

                if (selectedHidden) stateSelect.value = '';
            }

            function filterDistricts() {
                if (!rows) return;
                var countryId = countrySelect ? countrySelect.value : '';
                var stateId = stateSelect ? stateSelect.value : '';

                rows.querySelectorAll('select[name="districts[]"]').forEach(function (select) {
                    var selectedHidden = false;

                    select.querySelectorAll('option[data-state-id]').forEach(function (option) {
                        var matches = (!stateId || option.getAttribute('data-state-id') === stateId)
                            && (!countryId || option.getAttribute('data-country-id') === countryId);
                        option.hidden = !matches;
                        option.disabled = !matches;
                        if (!matches && option.selected) selectedHidden = true;
                    });

                    if (selectedHidden) select.value = '';
                });
            }

            if (countrySelect) {
                countrySelect.addEventListener('change', function () {
                    filterStates();
                    filterDistricts();
                });
            }

            if (stateSelect) {
                stateSelect.addEventListener('change', filterDistricts);
            }

            filterStates();
            filterDistricts();

            if (rows && addButton) {
                addButton.addEventListener('click', function () {
                    var first = rows.querySelector('.district-row');
                    if (!first) return;
                    var clone = first.cloneNode(true);
                    clone.querySelectorAll('select, input').forEach(function (field) {
                        field.value = '';
                    });
                    rows.appendChild(clone);
                    filterDistricts();
                });

                rows.addEventListener('click', function (event) {
                    var remove = event.target.closest('.district-remove');
                    if (!remove) return;
                    var row = remove.closest('.district-row');
                    if (row) row.remove();
                });
            }

            var note = document.getElementById('delivery-preview-note');

            document.querySelectorAll('[data-settings-placeholder]').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    if (note) {
                        note.hidden = false;
                        note.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            });
        })();
    </script>
@endsection
