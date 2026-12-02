<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliverySetting;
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

        return response()->json([
            'data' => [
                'site_url' => $setting->resolvedSiteUrl(),
                'sitemap_url' => $setting->resolvedSitemapUrl(),
                'delivery' => [
                    'mode' => $setting->mode,
                    'inside_charge' => $setting->inside_charge,
                    'outside_charge' => $setting->outside_charge,
                    'free_above' => $setting->free_above,
                    'default_charge' => $setting->default_charge,
                    'note' => $setting->note,
                ],
            ],
        ]);
    }
}
