<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryDistrictCharge;
use App\Models\DeliverySetting;
use App\Models\District;
use Illuminate\Http\JsonResponse;

class ShopSettingController extends Controller
{
    /**
     * Public shop settings the storefront needs — currently the dynamic
     * sitemap / site URL (used by Next.js sitemap.ts and robots.ts) plus
     * the delivery policy, so the frontend never hard-codes a domain.
     */
    public function __invoke(): JsonResponse
    {
        $setting = DeliverySetting::current();

        // Per-district charges configured in admin (Specific Delivery mode).
        // `charge` is null for districts without their own charge — those
        // fall back to the delivery `default_charge`.
        $districtCharges = DeliveryDistrictCharge::query()
            ->pluck('charge', 'district_id');

        $districts = District::query()
            ->with('state')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (District $district) => [
                'id' => $district->id,
                'name' => $district->name,
                'state' => $district->state?->name,
                'charge' => $districtCharges->has($district->id)
                    ? (float) $districtCharges->get($district->id)
                    : null,
            ])
            ->values();

        return response()->json([
            'data' => [
                'site_url' => $setting->resolvedSiteUrl(),
                'sitemap_url' => $setting->resolvedSitemapUrl(),
                // Public shop identity from Admin → Shop Setting → Shop
                // Information, used by the llms.txt / catalog feeds (and any
                // other public surface) so the shop name is never hard-coded.
                'shop' => [
                    'name' => filled($setting->business_name) ? $setting->business_name : 'VibesVeste',
                    'email' => $setting->shop_email,
                    'phone' => $setting->shop_phone,
                    'country' => $setting->shop_country,
                    'address' => $setting->shop_address,
                    'bio' => $setting->shop_bio,
                ],
                // Shop Settings toggles the storefront applies: VAT on
                // checkout totals, stock tracking, "X sold" display.
                'vat_percentage' => $setting->vatRate() > 0 ? $setting->vatRate() : null,
                'maintain_stock' => (bool) $setting->maintain_stock,
                'show_sold_count' => (bool) $setting->show_sold_count,
                'delivery' => [
                    'mode' => $setting->mode,
                    'inside_charge' => $setting->inside_charge !== null ? (float) $setting->inside_charge : null,
                    'outside_charge' => $setting->outside_charge !== null ? (float) $setting->outside_charge : null,
                    'free_above' => $setting->free_above !== null ? (float) $setting->free_above : null,
                    'default_charge' => $setting->default_charge !== null ? (float) $setting->default_charge : null,
                    'note' => $setting->note,
                    'districts' => $districts,
                ],
            ],
        ]);
    }
}
