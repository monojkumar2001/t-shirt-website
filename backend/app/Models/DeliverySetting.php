<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliverySetting extends Model
{
    protected $fillable = [
        'mode',
        'inside_charge',
        'outside_charge',
        'free_above',
        'default_charge',
        'note',
        'sitemap_url',
        'gtm_container_id',
        'ga4_measurement_id',
        'google_search_console_verification',
        'facebook_pixel_id',
        'facebook_access_token',
        'facebook_test_event_code',
        'telegram_bot_token',
        'telegram_chat_id',
        'telegram_alerts_enabled',
        'telegram_last_connected_at',
        'business_name',
        'business_type',
        'shop_email',
        'shop_phone',
        'shop_country',
        'shop_address',
        'shop_bio',
        'maintain_stock',
        'show_sold_count',
        'vat_percentage',
        'payment_process_message',
        'shop_logo_path',
        'seo_meta_title',
        'seo_meta_description',
        'seo_meta_keywords',
        'seo_meta_image_path',
        'seo_favicon_path',
    ];

    protected function casts(): array
    {
        return [
            'inside_charge' => 'decimal:2',
            'outside_charge' => 'decimal:2',
            'free_above' => 'decimal:2',
            'default_charge' => 'decimal:2',
            'telegram_alerts_enabled' => 'boolean',
            'telegram_last_connected_at' => 'datetime',
            'maintain_stock' => 'boolean',
            'show_sold_count' => 'boolean',
            'vat_percentage' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'mode' => 'regular',
            'inside_charge' => 60,
            'outside_charge' => 120,
            'default_charge' => 120,
        ]);
    }

    /** Storefront (Next.js) public URL, e.g. https://kenarooz.com — set via FRONTEND_URL. */
    public static function defaultSiteUrl(): string
    {
        return rtrim((string) config('app.frontend_url', 'http://localhost:3000'), '/');
    }

    public static function defaultSitemapUrl(): string
    {
        return static::defaultSiteUrl().'/sitemap.xml';
    }

    /** Saved sitemap URL wins; otherwise it is generated from the shop domain so it never stays hard-coded. */
    public function resolvedSitemapUrl(): string
    {
        $url = trim((string) ($this->sitemap_url ?? ''));

        return $url !== '' ? $url : static::defaultSitemapUrl();
    }

    /** AI discovery file (curated index), auto-generated from the shop domain. */
    public function resolvedLlmsUrl(): string
    {
        return $this->resolvedSiteUrl().'/llms.txt';
    }

    /** AI discovery file (extended catalog), auto-generated from the shop domain. */
    public function resolvedLlmsFullUrl(): string
    {
        return $this->resolvedSiteUrl().'/llms-full.txt';
    }

    /** Masked bot token for display, e.g. 887454******************************awZE. */
    public function maskedTelegramBotToken(): ?string
    {
        $token = trim((string) ($this->telegram_bot_token ?? ''));

        if ($token === '') {
            return null;
        }

        if (strlen($token) <= 10) {
            return substr($token, 0, 2).'********';
        }

        return substr($token, 0, 6).str_repeat('*', 30).substr($token, -4);
    }

    /** Facebook catalog feed (XML), auto-generated from the shop domain. */
    public function resolvedFacebookCatalogUrl(): string
    {
        return $this->resolvedSiteUrl().'/facebook-catalog.xml';
    }

    /** Site root derived from the sitemap URL (…/sitemap.xml → site root). */
    public function resolvedSiteUrl(): string
    {
        $sitemapUrl = $this->resolvedSitemapUrl();
        $suffix = '/sitemap.xml';

        if (str_ends_with($sitemapUrl, $suffix)) {
            return substr($sitemapUrl, 0, -strlen($suffix)) ?: static::defaultSiteUrl();
        }

        $host = parse_url($sitemapUrl, PHP_URL_HOST);

        if (is_string($host) && $host !== '') {
            $scheme = parse_url($sitemapUrl, PHP_URL_SCHEME) ?: 'https';
            $port = parse_url($sitemapUrl, PHP_URL_PORT);

            return $scheme.'://'.$host.($port ? ':'.$port : '');
        }

        return static::defaultSiteUrl();
    }
}
