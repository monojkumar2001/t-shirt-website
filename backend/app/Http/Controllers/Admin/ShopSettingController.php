<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DeliveryDistrictCharge;
use App\Models\DeliverySetting;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ShopSettingController extends Controller
{
    public function edit(): View
    {
        $setting = DeliverySetting::current();

        $districtCharges = DeliveryDistrictCharge::query()
            ->with('district.state.country')
            ->get()
            ->sortBy(fn (DeliveryDistrictCharge $charge) => $charge->district?->name)
            ->values();

        $firstCharge = $districtCharges->first();

        return view('admin.settings.delivery', [
            'setting' => $setting,
            'districtCharges' => $districtCharges,
            'countries' => $this->countries(),
            'states' => $this->states(),
            'districts' => $this->districts(),
            'sitemapUrl' => $setting->resolvedSitemapUrl(),
            'llmsUrl' => $setting->resolvedLlmsUrl(),
            'llmsFullUrl' => $setting->resolvedLlmsFullUrl(),
            'facebookCatalogUrl' => $setting->resolvedFacebookCatalogUrl(),
            'shopUrl' => $setting->resolvedSiteUrl(),
            'businessTypes' => ['Clothing & Apparel', 'Electronics & Gadgets', 'Home & Living', 'Beauty & Personal Care', 'Grocery & Food', 'Sports & Outdoors', 'Health & Wellness', 'Other'],
            'selectedCountryId' => $firstCharge?->district?->state?->country_id ?? $this->defaultCountryId(),
            'selectedStateId' => $firstCharge?->district?->state_id,
            'notePlaceholder' => 'Delivery inside Kolkata within 1-2 days, outside Kolkata within 3-5 days...',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mode' => ['required', 'in:regular,specific,free'],
            'inside_dhaka' => ['nullable', 'numeric', 'min:0'],
            'outside_dhaka' => ['nullable', 'numeric', 'min:0'],
            'free_above' => ['nullable', 'numeric', 'min:0'],
            'default_charge' => ['nullable', 'numeric', 'min:0'],
            'note_regular' => ['nullable', 'string'],
            'note_specific' => ['nullable', 'string'],
            'note_free' => ['nullable', 'string'],
            'sitemap_url' => ['nullable', 'url', 'max:2048'],
            'gtm_container_id' => ['nullable', 'string', 'max:100'],
            'ga4_measurement_id' => ['nullable', 'string', 'max:100'],
            'google_search_console_verification' => ['nullable', 'string', 'max:255'],
            'facebook_pixel_id' => ['nullable', 'string', 'max:100'],
            'facebook_access_token' => ['nullable', 'string', 'max:4096'],
            'facebook_test_event_code' => ['nullable', 'string', 'max:100'],
            'telegram_bot_token' => ['nullable', 'string', 'max:255'],
            'telegram_chat_id' => ['nullable', 'string', 'max:100'],
            'telegram_alerts_enabled' => ['nullable', 'boolean'],
            'action' => ['nullable', 'string', 'in:save,telegram_test'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'shop_email' => ['nullable', 'email', 'max:255'],
            'shop_phone' => ['nullable', 'string', 'max:50'],
            'shop_country' => ['nullable', 'string', 'max:100'],
            'shop_address' => ['nullable', 'string', 'max:500'],
            'shop_bio' => ['nullable', 'string'],
            'maintain_stock' => ['nullable', 'boolean'],
            'show_sold_count' => ['nullable', 'boolean'],
            'vat_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_process_message' => ['nullable', 'string'],
            'shop_logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'seo_meta_title' => ['nullable', 'string', 'max:255'],
            'seo_meta_description' => ['nullable', 'string'],
            'seo_meta_keywords' => ['nullable', 'string'],
            'seo_meta_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'seo_favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg,ico', 'max:1024'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'state_id' => ['nullable', 'integer', 'exists:states,id'],
            'districts' => ['nullable', 'array'],
            'districts.*' => ['nullable', 'integer', 'exists:districts,id'],
            'district_charges' => ['nullable', 'array'],
            'district_charges.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $setting = DeliverySetting::current();

        // Saving the auto-generated URL stores null, so the sitemap stays
        // dynamic (it follows FRONTEND_URL) until the admin types a custom one.
        $sitemapUrl = isset($data['sitemap_url']) ? trim((string) $data['sitemap_url']) : null;
        if ($sitemapUrl === '' || $sitemapUrl === DeliverySetting::defaultSitemapUrl()) {
            $sitemapUrl = null;
        }

        $setting->update([
            'mode' => $data['mode'],
            'inside_charge' => $data['inside_dhaka'] ?? null,
            'outside_charge' => $data['outside_dhaka'] ?? null,
            'free_above' => $data['free_above'] ?? null,
            'default_charge' => $data['default_charge'] ?? null,
            'note' => $data['note_'.$data['mode']] ?? $setting->note,
            'sitemap_url' => $sitemapUrl,
            'gtm_container_id' => ($v = trim((string) ($data['gtm_container_id'] ?? ''))) !== '' ? $v : null,
            'ga4_measurement_id' => ($v = trim((string) ($data['ga4_measurement_id'] ?? ''))) !== '' ? $v : null,
            'google_search_console_verification' => ($v = trim((string) ($data['google_search_console_verification'] ?? ''))) !== '' ? $v : null,
            'facebook_pixel_id' => ($v = trim((string) ($data['facebook_pixel_id'] ?? ''))) !== '' ? $v : null,
            'facebook_access_token' => ($v = trim((string) ($data['facebook_access_token'] ?? ''))) !== '' ? $v : null,
            'facebook_test_event_code' => ($v = trim((string) ($data['facebook_test_event_code'] ?? ''))) !== '' ? $v : null,
            // Blank token keeps the existing one — enter a new token only to replace it.
            'telegram_bot_token' => ($v = trim((string) ($data['telegram_bot_token'] ?? ''))) !== '' ? $v : $setting->telegram_bot_token,
            'telegram_chat_id' => ($v = trim((string) ($data['telegram_chat_id'] ?? ''))) !== '' ? $v : null,
            'telegram_alerts_enabled' => ! empty($data['telegram_alerts_enabled']),
            'business_name' => ($v = trim((string) ($data['business_name'] ?? ''))) !== '' ? $v : $setting->business_name,
            'business_type' => ($v = trim((string) ($data['business_type'] ?? ''))) !== '' ? $v : $setting->business_type,
            'shop_email' => ($v = trim((string) ($data['shop_email'] ?? ''))) !== '' ? $v : $setting->shop_email,
            'shop_phone' => ($v = trim((string) ($data['shop_phone'] ?? ''))) !== '' ? $v : null,
            'shop_country' => ($v = trim((string) ($data['shop_country'] ?? ''))) !== '' ? $v : $setting->shop_country,
            'shop_address' => ($v = trim((string) ($data['shop_address'] ?? ''))) !== '' ? $v : $setting->shop_address,
            'shop_bio' => ($v = trim((string) ($data['shop_bio'] ?? ''))) !== '' ? $v : $setting->shop_bio,
            'maintain_stock' => ! empty($data['maintain_stock']),
            'show_sold_count' => ! empty($data['show_sold_count']),
            'vat_percentage' => ($data['vat_percentage'] ?? '') === '' || ($data['vat_percentage'] ?? null) === null ? null : $data['vat_percentage'],
            'payment_process_message' => ($v = trim((string) ($data['payment_process_message'] ?? ''))) !== '' ? $v : null,
            'seo_meta_title' => ($v = trim((string) ($data['seo_meta_title'] ?? ''))) !== '' ? $v : null,
            'seo_meta_description' => ($v = trim((string) ($data['seo_meta_description'] ?? ''))) !== '' ? $v : null,
            'seo_meta_keywords' => ($v = trim((string) ($data['seo_meta_keywords'] ?? ''))) !== '' ? $v : null,
            'shop_logo_path' => $this->storeShopImage($request, 'shop_logo') ?? $setting->shop_logo_path,
            'seo_meta_image_path' => $this->storeShopImage($request, 'seo_meta_image') ?? $setting->seo_meta_image_path,
            'seo_favicon_path' => $this->storeShopImage($request, 'seo_favicon') ?? $setting->seo_favicon_path,
        ]);

        DeliveryDistrictCharge::query()->delete();

        $districtIds = $data['districts'] ?? [];
        $charges = $data['district_charges'] ?? [];

        foreach ($districtIds as $i => $districtId) {
            if (empty($districtId)) {
                continue;
            }

            $charge = $charges[$i] ?? null;

            DeliveryDistrictCharge::query()->updateOrCreate(
                ['district_id' => (int) $districtId],
                ['charge' => ($charge === null || $charge === '') ? ($data['default_charge'] ?? 0) : $charge],
            );
        }

        if (($data['action'] ?? 'save') === 'telegram_test') {
            return $this->sendTelegramTestMessage($setting->fresh());
        }

        return redirect()
            ->route('admin.settings.shop-setting')
            ->with('status', 'Delivery settings saved.');
    }

    /** Store an uploaded shop image (logo / meta image / favicon) in public/shop. */
    private function storeShopImage(Request $request, string $field): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $directory = public_path('shop');
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $filename = $field.'-'.now()->format('YmdHis').'-'.strtolower(Str::random(6)).'.'.strtolower($file->getClientOriginalExtension() ?: 'png');
        $file->move($directory, $filename);

        return 'shop/'.$filename;
    }

    /** Send a test message through the saved Telegram bot (Bot API sendMessage). */
    private function sendTelegramTestMessage(DeliverySetting $setting): RedirectResponse
    {
        $token = trim((string) ($setting->telegram_bot_token ?? ''));
        $chatId = trim((string) ($setting->telegram_chat_id ?? ''));

        if ($token === '' || $chatId === '') {
            return redirect()
                ->route('admin.settings.shop-setting')
                ->with('error', 'Save your Telegram bot token and Chat ID first, then send a test message.');
        }

        try {
            $response = Http::timeout(15)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => '✅ VibesVeste Telegram Order Alert connected. You will get a message here whenever a new order is placed.',
            ]);

            if ($response->successful() && $response->json('ok') === true) {
                $setting->update(['telegram_last_connected_at' => now()]);

                return redirect()
                    ->route('admin.settings.shop-setting')
                    ->with('status', 'Telegram test message sent. Check your Telegram!');
            }

            $description = (string) ($response->json('description') ?? 'Telegram rejected the message.');

            return redirect()
                ->route('admin.settings.shop-setting')
                ->with('error', 'Telegram test failed: '.$description);
        } catch (Throwable) {
            return redirect()
                ->route('admin.settings.shop-setting')
                ->with('error', 'Telegram test failed: could not reach Telegram. Check the server internet connection.');
        }
    }

    private function countries()
    {
        return Country::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    private function states()
    {
        return State::query()
            ->with('country')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function districts()
    {
        return District::query()
            ->with('state.country')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /** This store is built for India, so India is the default country everywhere. */
    private function defaultCountryId(): ?int
    {
        return Country::query()
            ->where('code', 'IN')
            ->orWhere('slug', 'india')
            ->orWhere('name', 'India')
            ->value('id');
    }
}
