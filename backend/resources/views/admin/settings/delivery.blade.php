@extends('layouts.admin')

@section('title', 'Shop Setting')
@section('heading', 'Shop Setting')
@section('subheading', 'Set your delivery policy as per your business')

{{-- Mobile only (≤900px): opens the inner Shop Settings sidebar as a
     left slide-in drawer, like the main admin sidebar. --}}
@section('page-head-action')
    <button class="settings-menu-btn" type="button" data-settings-menu-open aria-expanded="false" aria-controls="shop-settings-sidebar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 8h9M19 8h1M4 16h3M13 16h7"/><circle cx="16" cy="8" r="2.2"/><circle cx="10" cy="16" r="2.2"/></svg>
        Menu
    </button>
@endsection

@section('content')
    <form id="delivery-form" method="POST" action="{{ route('admin.settings.shop-setting.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="mode" id="delivery-mode" value="{{ old('mode', $setting->mode) }}">

        @php
            // Shop Information is the default view on a fresh load / refresh.
            // Another panel only opens first when its own fields fail validation.
            $shopInfoFields = ['business_name', 'business_type', 'shop_email', 'shop_phone', 'shop_country', 'shop_address', 'shop_bio', 'vat_percentage', 'payment_process_message', 'shop_logo', 'seo_meta_title', 'seo_meta_description', 'seo_meta_keywords', 'seo_meta_image', 'seo_favicon'];
            $sidePanelFields = ['sitemap_url', 'gtm_container_id', 'ga4_measurement_id', 'google_search_console_verification', 'facebook_pixel_id', 'facebook_access_token', 'facebook_test_event_code', 'telegram_bot_token', 'telegram_chat_id'];
            $deliveryFields = ['mode', 'inside_dhaka', 'outside_dhaka', 'free_above', 'default_charge', 'note_regular', 'note_specific', 'note_free', 'country_id', 'state_id', 'districts', 'districts.*', 'district_charges', 'district_charges.*'];
            $shopInfoOpen = $errors->hasAny($shopInfoFields) || ! $errors->hasAny(array_merge($sidePanelFields, $deliveryFields));
            $deliveryOpen = $errors->hasAny($deliveryFields) && ! $errors->hasAny(array_merge($sidePanelFields, $shopInfoFields));
        @endphp

      <div class="settings-backdrop" data-settings-menu-close aria-hidden="true"></div>

      <div class="settings-layout">
        {{-- Second sidebar: Shop Settings (left drawer on mobile) --}}
        <aside class="settings-sidebar" id="shop-settings-sidebar" aria-label="Shop Settings">
            <div class="settings-sidebar-head">
                <span class="settings-sidebar-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10v10h16V10M3 6l1.5-3h15L21 6l-1 4H4L3 6Z"/><path d="M9 20v-6h6v6"/></svg>
                </span>
                <div>
                    <strong>Shop Settings</strong>
                    <span>Manage your shop</span>
                </div>
                <button class="settings-sidebar-close" type="button" data-settings-menu-close aria-label="Close shop settings menu">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="settings-nav">
                <span class="settings-nav-label">General</span>
                <button class="settings-nav-link settings-nav-toggle {{ $shopInfoOpen ? 'is-active' : '' }}" type="button" data-shopinfo-menu aria-controls="shop-information-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10v10h16V10M3 6l1.5-3h15L21 6l-1 4H4L3 6Z"/><path d="M9 20v-6h6v6"/></svg>
                    Shop Information
                </button>
                <a class="settings-nav-link {{ $deliveryOpen ? 'is-active' : '' }}" href="{{ route('admin.settings.shop-setting') }}" data-delivery-menu>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>
                    Delivery Charges
                </a>

                <button class="settings-nav-link settings-nav-toggle {{ $errors->has('sitemap_url') ? 'is-active' : '' }}" type="button" data-sitemap-menu aria-controls="shop-sitemap-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
                    Shop Sitemap
                </button>

                <button class="settings-nav-link settings-nav-toggle" type="button" data-ai-menu aria-controls="ai-discovery-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h7l4 4v14H7V3Z"/><path d="M14 3v4h4M10 12h5M10 16h5"/></svg>
                    AI Discovery
                </button>

                <button class="settings-nav-link settings-nav-toggle" type="button" data-facebook-menu aria-controls="facebook-catalog-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21.9v-7.4h2.5l.4-2.9h-2.9V9.7c0-.84.23-1.4 1.44-1.4h1.54V5.7c-.27-.04-1.18-.11-2.24-.11-2.22 0-3.74 1.35-3.74 3.84v2.17H8v2.9h2.5v7.4a10 10 0 0 0 3 0Z"/></svg>
                    Facebook Catalog Feed
                </button>

                <button class="settings-nav-link settings-nav-toggle {{ $errors->hasAny(['gtm_container_id', 'ga4_measurement_id', 'google_search_console_verification']) ? 'is-active' : '' }}" type="button" data-gtm-menu aria-controls="google-tag-manager-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l7 9-7 9-7-9 7-9Z"/><path d="M5 12h14"/></svg>
                    Google Tag Manager
                </button>

                <button class="settings-nav-link settings-nav-toggle {{ $errors->hasAny(['facebook_pixel_id', 'facebook_access_token', 'facebook_test_event_code']) ? 'is-active' : '' }}" type="button" data-fbpixel-menu aria-controls="facebook-pixel-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21.9v-7.4h2.5l.4-2.9h-2.9V9.7c0-.84.23-1.4 1.44-1.4h1.54V5.7c-.27-.04-1.18-.11-2.24-.11-2.22 0-3.74 1.35-3.74 3.84v2.17H8v2.9h2.5v7.4a10 10 0 0 0 3 0Z"/></svg>
                    Facebook Pixel &amp; Conversion API
                </button>

                <button class="settings-nav-link settings-nav-toggle {{ $errors->hasAny(['telegram_bot_token', 'telegram_chat_id']) ? 'is-active' : '' }}" type="button" data-telegram-menu aria-controls="telegram-order-alert-panel">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.4 19 19.1c-.2 1-.8 1.3-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-1 .5l.3-4.7L19.4 6.9c.4-.3-.1-.5-.6-.2L7.2 14.2 2.7 12.8c-1-.3-1-1 .2-1.4l17.6-6.8c.8-.3 1.5.2 1.4.8Z"/></svg>
                    Telegram Order Alert
                </button>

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
                Set inside / outside Kolkata charges, district-wise charges, or make delivery free.
            </div>
        </aside>

        <div class="settings-main">
        @if ($errors->any())
            <div class="flash-error">{{ $errors->first() }}</div>
        @endif

        {{-- Mode selector --}}
        <div class="delivery-tabs" role="tablist" aria-label="Delivery mode" data-delivery-tabs @if (! $deliveryOpen) hidden @endif>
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
        <section class="card delivery-panel" data-delivery-panel="regular" @if ($setting->mode !== 'regular' || ! $deliveryOpen) hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-regular">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>
                </span>
                <div>
                    <h2>Regular Delivery</h2>
                    <p>Inside &amp; outside Kolkata charges</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="grid-2">
                    <div class="field">
                        <label for="inside_dhaka">Inside Kolkata (₹)</label>
                        <input id="inside_dhaka" name="inside_dhaka" type="number" min="0" step="0.01" value="{{ old('inside_dhaka', $setting->inside_charge) }}">
                    </div>
                    <div class="field">
                        <label for="outside_dhaka">Outside Kolkata (₹)</label>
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
        <section class="card delivery-panel" data-delivery-panel="specific" @if ($setting->mode !== 'specific' || ! $deliveryOpen) hidden @endif>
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
        <section class="card delivery-panel" data-delivery-panel="free" @if ($setting->mode !== 'free' || ! $deliveryOpen) hidden @endif>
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

        {{-- Shop Sitemap — opens on the right side from the Shop Sitemap menu --}}
        <section class="card delivery-panel sitemap-panel" id="shop-sitemap-panel" data-sitemap-panel @if (! $errors->has('sitemap_url')) hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-sitemap">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
                </span>
                <div>
                    <h2>Shop Sitemap</h2>
                    <p>Shop Sitemap URL for search engines</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="field">
                    <label for="sitemap_url">Shop Sitemap URL</label>
                    <span class="help">Submit this URL to Google Search Console and Bing Webmaster Tools to help search engines discover your shop pages.</span>
                    <div class="sitemap-url-row">
                        <input id="sitemap_url" name="sitemap_url" type="url" value="{{ old('sitemap_url', $sitemapUrl) }}" placeholder="https://your-shop.com/sitemap.xml" autocomplete="off" spellcheck="false">
                        <button class="settings-sitemap-copy" type="button" data-copy-sitemap data-copy-target="sitemap_url" aria-label="Copy sitemap URL">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            Copy
                        </button>
                    </div>
                    <span class="settings-sitemap-copied" data-sitemap-copied data-copied-note hidden>Copied to clipboard</span>
                    @error('sitemap_url')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="delivery-actions">
                    <button class="btn-delivery-save" type="submit">Update Sitemap URL</button>
                </div>
            </div>
        </section>

        {{-- AI discovery (llms.txt) — opens on the right side from the AI Discovery menu --}}
        <section class="card delivery-panel ai-panel" id="ai-discovery-panel" data-ai-panel hidden>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-ai">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h7l4 4v14H7V3Z"/><path d="M14 3v4h4M10 12h5M10 16h5"/></svg>
                </span>
                <div>
                    <h2>AI discovery (llms.txt)</h2>
                    <p>Helps ChatGPT, Claude, Perplexity and other AI systems understand your store</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="field">
                    <label for="llms_url">llms.txt (curated index)</label>
                    <div class="sitemap-url-row">
                        <input id="llms_url" type="url" value="{{ $llmsUrl }}" readonly autocomplete="off" spellcheck="false">
                        <button class="settings-sitemap-copy" type="button" data-copy-target="llms_url" aria-label="Copy llms.txt URL">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            Copy
                        </button>
                    </div>
                </div>

                <div class="field">
                    <label for="llms_full_url">llms-full.txt (extended catalog)</label>
                    <div class="sitemap-url-row">
                        <input id="llms_full_url" type="url" value="{{ $llmsFullUrl }}" readonly autocomplete="off" spellcheck="false">
                        <button class="settings-sitemap-copy" type="button" data-copy-target="llms_full_url" aria-label="Copy llms-full.txt URL">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            Copy
                        </button>
                    </div>
                </div>

                <span class="settings-sitemap-copied" data-copied-note hidden>Copied to clipboard</span>

                <p class="ai-discovery-note">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                    Auto-generated from your shop name, products, categories and blog posts. Updates hourly.
                </p>
            </div>
        </section>

        {{-- Facebook catalog feed (XML) — opens on the right side from the Facebook Catalog Feed menu --}}
        <section class="card delivery-panel facebook-panel" id="facebook-catalog-panel" data-facebook-panel hidden>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-facebook">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21.9v-7.4h2.5l.4-2.9h-2.9V9.7c0-.84.23-1.4 1.44-1.4h1.54V5.7c-.27-.04-1.18-.11-2.24-.11-2.22 0-3.74 1.35-3.74 3.84v2.17H8v2.9h2.5v7.4a10 10 0 0 0 3 0Z"/></svg>
                </span>
                <div>
                    <h2>Facebook catalog feed (XML)</h2>
                    <p>Paste this URL in Meta Business Suite &rarr; Commerce Manager &rarr; Catalog &rarr; Data sources &rarr; Add items &rarr; Data feed (RSS / XML)</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="field">
                    <label for="facebook_catalog_url">Store URL (slug or custom domain)</label>
                    <div class="sitemap-url-row">
                        <input id="facebook_catalog_url" type="url" value="{{ $facebookCatalogUrl }}" readonly autocomplete="off" spellcheck="false">
                        <button class="settings-sitemap-copy" type="button" data-copy-target="facebook_catalog_url" aria-label="Copy Facebook catalog feed URL">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            Copy
                        </button>
                    </div>
                </div>

                <span class="settings-sitemap-copied" data-copied-note hidden>Copied to clipboard</span>

                <p class="ai-discovery-note">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                    <span>Google Merchant-style RSS (<code class="feed-code">g:</code>). Active products with an image only.</span>
                </p>
            </div>
        </section>

        {{-- Google Tag Manager — opens on the right side from the Google Tag Manager menu --}}
        <section class="card delivery-panel gtm-panel" id="google-tag-manager-panel" data-gtm-panel @if (! $errors->hasAny(['gtm_container_id', 'ga4_measurement_id', 'google_search_console_verification'])) hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-gtm">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l7 9-7 9-7-9 7-9Z"/><path d="M5 12h14"/></svg>
                </span>
                <div>
                    <h2>Google Tag Manager</h2>
                    <p>Centralized tag management</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="field">
                    <label for="gtm_container_id">GTM Container ID</label>
                    <input id="gtm_container_id" name="gtm_container_id" type="text" value="{{ old('gtm_container_id', $setting->gtm_container_id) }}" placeholder="GTM-ABC1234" autocomplete="off" spellcheck="false">
                    <span class="tracking-hint">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                        Format: GTM-ABC1234
                    </span>
                    @error('gtm_container_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="ga4_measurement_id">GA4 Measurement ID <span class="help">(optional)</span></label>
                    <input id="ga4_measurement_id" name="ga4_measurement_id" type="text" value="{{ old('ga4_measurement_id', $setting->ga4_measurement_id) }}" placeholder="G-123ABC456D" autocomplete="off" spellcheck="false">
                    <span class="tracking-hint">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                        Example: G-123ABC456D
                    </span>
                    @error('ga4_measurement_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="google_search_console_verification">Google Search Console Verification <span class="help">(meta token)</span></label>
                    <input id="google_search_console_verification" name="google_search_console_verification" type="text" value="{{ old('google_search_console_verification', $setting->google_search_console_verification) }}" placeholder="Paste the verification content value" autocomplete="off" spellcheck="false">
                    <span class="tracking-hint">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                        <span>Search Console &rarr; Settings &rarr; Ownership verification &rarr; HTML tag &rarr; copy the <code class="feed-code">content</code> value.</span>
                    </span>
                    @error('google_search_console_verification')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="delivery-actions">
                    <button class="btn-delivery-save" type="submit">Save Tag Manager Settings</button>
                </div>
            </div>
        </section>

        {{-- Facebook Pixel & Conversion API — opens on the right side from the Facebook Pixel menu --}}
        <section class="card delivery-panel fbpixel-panel" id="facebook-pixel-panel" data-fbpixel-panel @if (! $errors->hasAny(['facebook_pixel_id', 'facebook_access_token', 'facebook_test_event_code'])) hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-facebook">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21.9v-7.4h2.5l.4-2.9h-2.9V9.7c0-.84.23-1.4 1.44-1.4h1.54V5.7c-.27-.04-1.18-.11-2.24-.11-2.22 0-3.74 1.35-3.74 3.84v2.17H8v2.9h2.5v7.4a10 10 0 0 0 3 0Z"/></svg>
                </span>
                <div>
                    <h2>Facebook Pixel &amp; Conversion API</h2>
                    <p>Event tracking and ad optimization</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="grid-2">
                    <div class="field">
                        <label for="facebook_pixel_id">Pixel ID</label>
                        <input id="facebook_pixel_id" name="facebook_pixel_id" type="text" value="{{ old('facebook_pixel_id', $setting->facebook_pixel_id) }}" placeholder="1053010770886399" autocomplete="off" spellcheck="false">
                        @error('facebook_pixel_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field">
                        <label for="facebook_access_token">Access Token</label>
                        <input id="facebook_access_token" name="facebook_access_token" type="text" value="{{ old('facebook_access_token', $setting->facebook_access_token) }}" placeholder="EAA..." autocomplete="off" spellcheck="false">
                        @error('facebook_access_token')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="facebook_test_event_code">Test Event Code <span class="help">(optional)</span></label>
                    <input id="facebook_test_event_code" name="facebook_test_event_code" type="text" value="{{ old('facebook_test_event_code', $setting->facebook_test_event_code) }}" placeholder="TEST12345" autocomplete="off" spellcheck="false">
                    <span class="tracking-hint">For testing only. Remove after verification.</span>
                    @error('facebook_test_event_code')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="delivery-actions">
                    <button class="btn-delivery-save" type="submit">Save Pixel Settings</button>
                </div>
            </div>
        </section>

        {{-- Telegram Order Alert — opens on the right side from the Telegram Order Alert menu --}}
        <section class="card delivery-panel telegram-panel" id="telegram-order-alert-panel" data-telegram-panel @if (! $errors->hasAny(['telegram_bot_token', 'telegram_chat_id'])) hidden @endif>
            <div class="delivery-panel-head">
                <span class="delivery-panel-icon is-telegram">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.4 19 19.1c-.2 1-.8 1.3-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-1 .5l.3-4.7L19.4 6.9c.4-.3-.1-.5-.6-.2L7.2 14.2 2.7 12.8c-1-.3-1-1 .2-1.4l17.6-6.8c.8-.3 1.5.2 1.4.8Z"/></svg>
                </span>
                <div>
                    <h2>Telegram Order Alert</h2>
                    <p>Get a Telegram message whenever a new order is placed</p>
                </div>
            </div>
            <div class="delivery-panel-body">
                <div class="tg-howto">
                    <strong>How to connect</strong>
                    <ol>
                        <li>Open Telegram and message <b>@BotFather</b></li>
                        <li>Create a bot with <b>/newbot</b> and copy the <b>bot token</b></li>
                        <li>Message <b>@userinfobot</b> and copy your <b>personal Id</b> (this is the Chat ID &mdash; do not use the bot's ID)</li>
                        <li>Open your <b>new bot</b> and tap <b>Start</b> / send <b>/start</b> once</li>
                        <li>Paste <b>token</b> + your personal <b>Chat ID</b> below, enable, save, then test</li>
                    </ol>
                </div>

                <div class="tg-bot-head">
                    <span class="delivery-panel-icon is-telegram">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.4 19 19.1c-.2 1-.8 1.3-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-1 .5l.3-4.7L19.4 6.9c.4-.3-.1-.5-.6-.2L7.2 14.2 2.7 12.8c-1-.3-1-1 .2-1.4l17.6-6.8c.8-.3 1.5.2 1.4.8Z"/></svg>
                    </span>
                    <div>
                        <h3>Bot connection</h3>
                        <p>Use your own Telegram bot from BotFather</p>
                    </div>
                </div>

                @if ($setting->telegram_last_connected_at)
                    <div class="tg-connected">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9a6 6 0 1 1 12 0c0 7 3 7 3 7H3s3 0 3-7Zm6 11a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Z"/></svg>
                        <span>
                            <strong>Connected</strong>
                            <small>Last connected {{ $setting->telegram_last_connected_at->format('n/j/Y, h:i:s A') }}</small>
                        </span>
                    </div>
                @elseif ($setting->telegram_bot_token && $setting->telegram_chat_id)
                    <div class="tg-connected is-saved">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9a6 6 0 1 1 12 0c0 7 3 7 3 7H3s3 0 3-7Zm6 11a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Z"/></svg>
                        <span>
                            <strong>Saved</strong>
                            <small>Send a test message to verify the connection</small>
                        </span>
                    </div>
                @endif

                <div class="field tg-enable-row">
                    <label for="telegram_alerts_enabled">Enable alerts:</label>
                    <label class="tg-switch">
                        <input id="telegram_alerts_enabled" name="telegram_alerts_enabled" type="checkbox" value="1" @checked(old('telegram_alerts_enabled', $setting->telegram_alerts_enabled))>
                        <span class="tg-slider"></span>
                    </label>
                    <span class="tg-enable-state">{{ $setting->telegram_alerts_enabled ? 'On' : 'Off' }}</span>
                </div>

                <div class="field">
                    <label for="telegram_bot_token">Bot Token</label>
                    <input id="telegram_bot_token" name="telegram_bot_token" type="text" value="" placeholder="{{ $setting->maskedTelegramBotToken() ?? '887454...awZE' }}" autocomplete="off" spellcheck="false">
                    <span class="tracking-hint">Leave blank to keep the existing token. Enter a new token only to replace it.</span>
                    @error('telegram_bot_token')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="telegram_chat_id">Chat ID</label>
                    <input id="telegram_chat_id" name="telegram_chat_id" type="text" value="{{ old('telegram_chat_id', $setting->telegram_chat_id) }}" placeholder="8698954352" autocomplete="off" spellcheck="false">
                    <span class="tracking-hint">Your personal Telegram user ID from @userinfobot &mdash; not the bot ID</span>
                    @error('telegram_chat_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="tg-actions">
                    <button class="btn-delivery-save" type="submit" name="action" value="save">Save Changes</button>
                    <button class="btn-tg-test" type="submit" name="action" value="telegram_test">Send test message</button>
                </div>
            </div>
        </section>

        {{-- Shop Information — opens on the right side from the Shop Information menu --}}
        <div class="shopinfo-stack" id="shop-information-panel" data-shopinfo-panel @if (! $shopInfoOpen) hidden @endif>
          <div class="shopinfo-main">
            {{-- Shop Basic Information --}}
            <section class="card delivery-panel">
                <div class="delivery-panel-head">
                    <span class="delivery-panel-icon is-shopinfo">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10v10h16V10M3 6l1.5-3h15L21 6l-1 4H4L3 6Z"/><path d="M9 20v-6h6v6"/></svg>
                    </span>
                    <div>
                        <h2>Shop Basic Information</h2>
                        <p>Update your business details</p>
                    </div>
                </div>
                <div class="delivery-panel-body">
                    <div class="grid-2">
                        <div class="field">
                            <label for="business_name">Business Name <span class="req">*</span></label>
                            <input id="business_name" name="business_name" type="text" value="{{ old('business_name', $setting->business_name) }}" placeholder="VibesVeste">
                            @error('business_name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="business_type">Business Type <span class="req">*</span></label>
                            <select id="business_type" name="business_type">
                                <option value="">Select business type</option>
                                @foreach ($businessTypes as $type)
                                    <option value="{{ $type }}" @selected(old('business_type', $setting->business_type) === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('business_type')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="field">
                            <label for="shop_email">Shop Email <span class="req">*</span></label>
                            <input id="shop_email" name="shop_email" type="email" value="{{ old('shop_email', $setting->shop_email) }}" placeholder="info@yourshop.com">
                            @error('shop_email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="shop_phone">Phone Number</label>
                            <input id="shop_phone" name="shop_phone" type="text" value="{{ old('shop_phone', $setting->shop_phone) }}" placeholder="+91 00000 00000">
                            @error('shop_phone')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="field">
                            <label for="shop_country">Country <span class="req">*</span></label>
                            <select id="shop_country" name="shop_country">
                                <option value="">Select country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->name }}" @selected(old('shop_country', $setting->shop_country ?? 'India') === $country->name)>{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('shop_country')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="shop_address">Shop Address <span class="req">*</span></label>
                            <input id="shop_address" name="shop_address" type="text" value="{{ old('shop_address', $setting->shop_address) }}" placeholder="Kolkata, West Bengal">
                            @error('shop_address')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="field">
                        <label for="shop_bio">Shop Details / Bio <span class="req">*</span></label>
                        <textarea id="shop_bio" name="shop_bio" placeholder="Tell customers about your shop...">{{ old('shop_bio', $setting->shop_bio) }}</textarea>
                        @error('shop_bio')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="delivery-actions">
                        <button class="btn-delivery-save" type="submit">Update Shop Info</button>
                    </div>
                </div>
            </section>

            {{-- Shop Settings (stock / sold count / VAT / payment message) --}}
            <section class="card delivery-panel">
                <div class="delivery-panel-head">
                    <span class="delivery-panel-icon is-shopsettings">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7 7 0 0 0-2-1.2L14 3h-4l-.5 2.6a7 7 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6A7 7 0 0 0 5 12c0 .4 0 .8.1 1.2l-2 1.6 2 3.4 2.4-1a7 7 0 0 0 2 1.2L10 21h4l.5-2.6a7 7 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2Z"/></svg>
                    </span>
                    <div>
                        <h2>Shop Settings</h2>
                        <p>Configure stock, visibility &amp; payment options</p>
                    </div>
                </div>
                <div class="delivery-panel-body">
                    <div class="setting-toggle-row">
                        <div>
                            <strong>Maintain Stock Quantity</strong>
                            <p>When enabled, products with zero stock will automatically show as "Out of Stock" on your storefront.</p>
                        </div>
                        <span class="toggle-badge {{ $setting->maintain_stock ? 'is-on' : 'is-off' }}" data-badge-for="maintain_stock">{{ $setting->maintain_stock ? 'Enabled' : 'Disabled' }}</span>
                        <label class="tg-switch is-green">
                            <input id="maintain_stock" name="maintain_stock" type="checkbox" value="1" data-badge-input="maintain_stock" data-badge-on="Enabled" data-badge-off="Disabled" @checked(old('maintain_stock', $setting->maintain_stock))>
                            <span class="tg-slider"></span>
                        </label>
                    </div>
                    <div class="setting-toggle-row">
                        <div>
                            <strong>Show Product Sold Count</strong>
                            <p>Display how many times each product has been sold (e.g., "125 people bought this"). Great for building trust and urgency!</p>
                        </div>
                        <span class="toggle-badge is-purple {{ $setting->show_sold_count ? '' : 'is-off' }}" data-badge-for="show_sold_count">{{ $setting->show_sold_count ? 'Visible' : 'Hidden' }}</span>
                        <label class="tg-switch is-purple">
                            <input id="show_sold_count" name="show_sold_count" type="checkbox" value="1" data-badge-input="show_sold_count" data-badge-on="Visible" data-badge-off="Hidden" @checked(old('show_sold_count', $setting->show_sold_count))>
                            <span class="tg-slider"></span>
                        </label>
                    </div>
                    <div class="field">
                        <label for="vat_percentage">VAT / Tax Percentage (%)</label>
                        <div class="vat-row">
                            <span>%</span>
                            <input id="vat_percentage" name="vat_percentage" type="number" min="0" max="100" step="0.01" value="{{ old('vat_percentage', $setting->vat_percentage) }}" placeholder="0">
                        </div>
                        <span class="tracking-hint">This percentage will be added to all orders automatically.</span>
                        @error('vat_percentage')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="payment_process_message">Payment Process Message</label>
                        <textarea id="payment_process_message" name="payment_process_message" placeholder="Example: Please send payment to bKash: 01XXX-XXXXXX (Personal) → Mention your Order ID in the reference. After payment, your order will be confirmed within 10 minutes.">{{ old('payment_process_message', $setting->payment_process_message) }}</textarea>
                        <span class="tracking-hint">This message will appear on the checkout page for customers.</span>
                        @error('payment_process_message')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="delivery-actions">
                        <button class="btn-delivery-save" type="submit">Update Shop Settings</button>
                    </div>
                </div>
            </section>

            {{-- SEO Settings --}}
            <section class="card delivery-panel">
                <div class="delivery-panel-head">
                    <span class="delivery-panel-icon is-seo">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    </span>
                    <div>
                        <h2>SEO Settings</h2>
                        <p>Optimize your SEO with meta tags and images</p>
                    </div>
                </div>
                <div class="delivery-panel-body">
                    <div class="field">
                        <label for="seo_meta_title">Meta Title</label>
                        <input id="seo_meta_title" name="seo_meta_title" type="text" value="{{ old('seo_meta_title', $setting->seo_meta_title) }}" placeholder="Your Shop | Quality Products" data-char-input data-char-max="60" data-char-for="seo-title-count">
                        <span class="char-count"><span id="seo-title-count">{{ \Illuminate\Support\Str::length(old('seo_meta_title', $setting->seo_meta_title) ?? '') }}</span>/60 characters</span>
                        @error('seo_meta_title')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="seo_meta_description">Meta Description</label>
                        <textarea id="seo_meta_description" name="seo_meta_description" placeholder="Describe your shop for search engines..." data-char-input data-char-max="160" data-char-for="seo-desc-count">{{ old('seo_meta_description', $setting->seo_meta_description) }}</textarea>
                        <span class="char-count"><span id="seo-desc-count">{{ \Illuminate\Support\Str::length(old('seo_meta_description', $setting->seo_meta_description) ?? '') }}</span>/160 characters</span>
                        @error('seo_meta_description')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="seo_meta_keywords">Meta Keywords</label>
                        <input id="seo_meta_keywords" name="seo_meta_keywords" type="text" value="{{ old('seo_meta_keywords', $setting->seo_meta_keywords) }}" placeholder="online shop, t-shirts, fashion">
                        <span class="tracking-hint">Separate keywords with commas</span>
                        @error('seo_meta_keywords')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label>Meta Image (1200x630 recommended)</label>
                        <div class="upload-drop-box">
                            @if ($setting->seo_meta_image_path)
                                <img id="seo-meta-preview" src="{{ asset($setting->seo_meta_image_path) }}" alt="Meta image">
                            @else
                                <img id="seo-meta-preview" src="" alt="Meta image" hidden>
                                <span class="upload-placeholder is-wide" data-placeholder-for="seo-meta-preview">No meta image yet</span>
                            @endif
                            <label class="btn-delivery-save upload-btn is-sm" for="seo_meta_image">Upload Meta Image</label>
                            <input id="seo_meta_image" name="seo_meta_image" type="file" accept=".png,.jpg,.jpeg,.webp,.svg" data-preview-target="seo-meta-preview" hidden>
                            <span class="file-name" data-file-name-for="seo_meta_image"></span>
                        </div>
                        @error('seo_meta_image')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label>Favicon (32x32 or 16x16)</label>
                        <div class="upload-drop-box">
                            @if ($setting->seo_favicon_path)
                                <img id="seo-favicon-preview" class="favicon-preview" src="{{ asset($setting->seo_favicon_path) }}" alt="Favicon">
                            @else
                                <img id="seo-favicon-preview" class="favicon-preview" src="" alt="Favicon" hidden>
                                <span class="upload-placeholder is-wide is-favicon" data-placeholder-for="seo-favicon-preview">No favicon yet</span>
                            @endif
                            <label class="btn-tg-test upload-btn is-sm" for="seo_favicon">Change Favicon</label>
                            <input id="seo_favicon" name="seo_favicon" type="file" accept=".png,.jpg,.jpeg,.webp,.svg,.ico" data-preview-target="seo-favicon-preview" hidden>
                            <span class="file-name" data-file-name-for="seo_favicon"></span>
                        </div>
                        @error('seo_favicon')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="delivery-actions">
                        <button class="btn-delivery-save" type="submit">Save SEO Settings</button>
                    </div>
                </div>
            </section>
          </div>

          <aside class="shopinfo-side">
            {{-- Your Shop QR Code --}}
            <section class="card delivery-panel">
                <div class="delivery-panel-head">
                    <span class="delivery-panel-icon is-qr">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM21 14v.01M14 21v.01M18 18h3v3h-3z"/></svg>
                    </span>
                    <div>
                        <h2>Your Shop QR Code</h2>
                        <p>Scan to visit your store instantly</p>
                    </div>
                </div>
                <div class="delivery-panel-body">
                    <div class="qr-wrap">
                        <div class="qr-box">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&margin=8&data={{ urlencode($shopUrl) }}" alt="Shop QR Code" width="240" height="240">
                            @if ($setting->shop_logo_path)
                                <img class="qr-logo" src="{{ asset($setting->shop_logo_path) }}" alt="">
                            @endif
                        </div>
                    </div>
                    <div class="qr-url-row">
                        <input id="shop_url" type="url" value="{{ $shopUrl }}" readonly autocomplete="off" spellcheck="false">
                        <button class="qr-icon-btn" type="button" data-copy-target="shop_url" aria-label="Copy shop URL">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        </button>
                        <a class="qr-icon-btn" href="{{ $shopUrl }}" target="_blank" rel="noopener" aria-label="Open shop">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M14 4h6v6M20 4 11 13M9 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-3"/></svg>
                        </a>
                    </div>
                    <span class="settings-sitemap-copied" data-copied-note hidden>Copied to clipboard</span>
                    <a class="btn-qr-download" href="https://api.qrserver.com/v1/create-qr-code/?size=900x900&margin=12&format=png&data={{ urlencode($shopUrl) }}" download="shop-qr-code.png" target="_blank" rel="noopener">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16"/></svg>
                        Download QR Code
                    </a>
                    <p class="qr-note">Use this QR code on posters, business cards, or packaging<br>Includes your shop logo automatically</p>
                </div>
            </section>

            {{-- Shop Logo --}}
            <section class="card delivery-panel">
                <div class="delivery-panel-head">
                    <span class="delivery-panel-icon is-logo">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="1.6"/><path d="m21 15-4.5-4.5L7 20"/></svg>
                    </span>
                    <div>
                        <h2>Shop Logo</h2>
                        <p>Upload your shop logo to display on your storefront</p>
                    </div>
                </div>
                <div class="delivery-panel-body">
                    <div class="upload-preview-box">
                        @if ($setting->shop_logo_path)
                            <img id="shop-logo-preview" src="{{ asset($setting->shop_logo_path) }}" alt="Shop logo">
                        @else
                            <img id="shop-logo-preview" src="" alt="Shop logo" hidden>
                            <span class="upload-placeholder" data-placeholder-for="shop-logo-preview">{{ \Illuminate\Support\Str::substr($setting->business_name ?? 'VibesVeste', 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="upload-actions">
                        <label class="btn-delivery-save upload-btn" for="shop_logo">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16V4m0 0 4 4m-4-4L8 8M4 20h16"/></svg>
                            Change Logo
                        </label>
                        <input id="shop_logo" name="shop_logo" type="file" accept=".png,.jpg,.jpeg,.webp,.svg" data-preview-target="shop-logo-preview" hidden>
                        <span class="file-name" data-file-name-for="shop_logo"></span>
                    </div>
                    @error('shop_logo')<span class="field-error">{{ $message }}</span>@enderror
                    <hr class="delivery-divider">
                    <div class="delivery-actions">
                        <button class="btn-delivery-save" type="submit">Save Logo</button>
                    </div>
                </div>
            </section>

          </aside>
        </div>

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

            var deliveryMenu = document.querySelector('[data-delivery-menu]');
            var sitemapMenu = document.querySelector('[data-sitemap-menu]');
            var aiMenu = document.querySelector('[data-ai-menu]');
            var facebookMenu = document.querySelector('[data-facebook-menu]');
            var gtmMenu = document.querySelector('[data-gtm-menu]');
            var fbpixelMenu = document.querySelector('[data-fbpixel-menu]');
            var telegramMenu = document.querySelector('[data-telegram-menu]');
            var shopInfoMenu = document.querySelector('[data-shopinfo-menu]');
            var deliveryTabs = document.querySelector('[data-delivery-tabs]');
            var sitemapPanel = document.querySelector('[data-sitemap-panel]');
            var aiPanel = document.querySelector('[data-ai-panel]');
            var facebookPanel = document.querySelector('[data-facebook-panel]');
            var gtmPanel = document.querySelector('[data-gtm-panel]');
            var fbpixelPanel = document.querySelector('[data-fbpixel-panel]');
            var telegramPanel = document.querySelector('[data-telegram-panel]');
            var shopInfoPanel = document.querySelector('[data-shopinfo-panel]');

            function setActiveMenu(active) {
                if (deliveryMenu) deliveryMenu.classList.toggle('is-active', active === 'delivery');
                if (sitemapMenu) sitemapMenu.classList.toggle('is-active', active === 'sitemap');
                if (aiMenu) aiMenu.classList.toggle('is-active', active === 'ai');
                if (facebookMenu) facebookMenu.classList.toggle('is-active', active === 'facebook');
                if (gtmMenu) gtmMenu.classList.toggle('is-active', active === 'gtm');
                if (fbpixelMenu) fbpixelMenu.classList.toggle('is-active', active === 'fbpixel');
                if (telegramMenu) telegramMenu.classList.toggle('is-active', active === 'telegram');
                if (shopInfoMenu) shopInfoMenu.classList.toggle('is-active', active === 'shopinfo');
            }

            function hideSidePanels() {
                if (sitemapPanel) sitemapPanel.hidden = true;
                if (aiPanel) aiPanel.hidden = true;
                if (facebookPanel) facebookPanel.hidden = true;
                if (gtmPanel) gtmPanel.hidden = true;
                if (fbpixelPanel) fbpixelPanel.hidden = true;
                if (telegramPanel) telegramPanel.hidden = true;
                if (shopInfoPanel) shopInfoPanel.hidden = true;
            }

            function showDelivery() {
                hideSidePanels();
                if (deliveryTabs) deliveryTabs.hidden = false;
                if (modeInput && modeInput.value) setMode(modeInput.value);
                setActiveMenu('delivery');
            }

            function showSitemap() {
                hideSidePanels();
                if (sitemapPanel) sitemapPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('sitemap');
            }

            function showAiDiscovery() {
                hideSidePanels();
                if (aiPanel) aiPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('ai');
            }

            function showFacebookCatalog() {
                hideSidePanels();
                if (facebookPanel) facebookPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('facebook');
            }

            function showGoogleTagManager() {
                hideSidePanels();
                if (gtmPanel) gtmPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('gtm');
            }

            function showFacebookPixel() {
                hideSidePanels();
                if (fbpixelPanel) fbpixelPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('fbpixel');
            }

            function showTelegram() {
                hideSidePanels();
                if (telegramPanel) telegramPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('telegram');
            }

            function showShopInfo() {
                hideSidePanels();
                if (shopInfoPanel) shopInfoPanel.hidden = false;
                if (deliveryTabs) deliveryTabs.hidden = true;
                panels.forEach(function (panel) { panel.hidden = true; });
                setActiveMenu('shopinfo');
            }

            if (deliveryMenu) {
                deliveryMenu.addEventListener('click', function (event) {
                    event.preventDefault();
                    showDelivery();
                });
            }

            if (sitemapMenu) {
                sitemapMenu.addEventListener('click', showSitemap);
            }

            if (aiMenu) {
                aiMenu.addEventListener('click', showAiDiscovery);
            }

            if (facebookMenu) {
                facebookMenu.addEventListener('click', showFacebookCatalog);
            }

            if (gtmMenu) {
                gtmMenu.addEventListener('click', showGoogleTagManager);
            }

            if (gtmPanel && !gtmPanel.hidden) {
                showGoogleTagManager();
            }

            if (fbpixelMenu) {
                fbpixelMenu.addEventListener('click', showFacebookPixel);
            }

            if (fbpixelPanel && !fbpixelPanel.hidden) {
                showFacebookPixel();
            }

            if (telegramMenu) {
                telegramMenu.addEventListener('click', showTelegram);
            }

            if (telegramPanel && !telegramPanel.hidden) {
                showTelegram();
            }

            if (shopInfoMenu) {
                shopInfoMenu.addEventListener('click', showShopInfo);
            }

            if (shopInfoPanel && !shopInfoPanel.hidden) {
                showShopInfo();
            }

            // Live badge text for Shop Settings toggles
            document.querySelectorAll('[data-badge-input]').forEach(function (input) {
                input.addEventListener('change', function () {
                    var badge = document.querySelector('[data-badge-for="' + input.getAttribute('data-badge-input') + '"]');
                    if (badge) {
                        badge.textContent = input.checked ? input.getAttribute('data-badge-on') : input.getAttribute('data-badge-off');
                        badge.classList.toggle('is-off', !input.checked);
                    }
                });
            });

            // Live character counters (SEO)
            document.querySelectorAll('[data-char-input]').forEach(function (input) {
                var counter = document.getElementById(input.getAttribute('data-char-for'));
                if (!counter) return;
                input.addEventListener('input', function () {
                    counter.textContent = input.value.length;
                });
            });

            // Live image preview + file name for uploads
            document.querySelectorAll('[data-preview-target]').forEach(function (input) {
                input.addEventListener('change', function () {
                    var file = input.files && input.files[0];
                    var nameEl = document.querySelector('[data-file-name-for="' + input.id + '"]');
                    if (nameEl) nameEl.textContent = file ? file.name : '';
                    if (!file) return;
                    var preview = document.getElementById(input.getAttribute('data-preview-target'));
                    if (preview) {
                        preview.src = URL.createObjectURL(file);
                        preview.hidden = false;
                        var placeholder = document.querySelector('[data-placeholder-for="' + preview.id + '"]');
                        if (placeholder) placeholder.hidden = true;
                    }
                });
            });

            var telegramToggle = document.getElementById('telegram_alerts_enabled');
            var telegramState = document.querySelector('.tg-enable-state');

            if (telegramToggle && telegramState) {
                telegramToggle.addEventListener('change', function () {
                    telegramState.textContent = telegramToggle.checked ? 'On' : 'Off';
                });
            }

            if (sitemapPanel && !sitemapPanel.hidden) {
                showSitemap();
            }

            document.querySelectorAll('[data-copy-target]').forEach(function (copyButton) {
                copyButton.addEventListener('click', function () {
                    var input = document.getElementById(copyButton.getAttribute('data-copy-target'));
                    if (!input) return;

                    var panelBody = copyButton.closest('.delivery-panel-body');
                    var copiedNote = panelBody ? panelBody.querySelector('[data-copied-note]') : null;

                    var done = function () {
                        if (copiedNote) {
                            copiedNote.hidden = false;
                            window.setTimeout(function () { copiedNote.hidden = true; }, 2200);
                        }
                    };

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(input.value).then(done, function () {
                            input.select();
                            document.execCommand('copy');
                            done();
                        });
                    } else {
                        input.select();
                        document.execCommand('copy');
                        done();
                    }
                });
            });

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
