<?php

namespace Tests\Feature;

use App\Models\DeliverySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopSettingSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_shop_setting_api_returns_dynamic_default_sitemap_url(): void
    {
        config(['app.frontend_url' => 'https://example-shop.com']);

        $this->getJson('/api/shop-setting')
            ->assertOk()
            ->assertJsonPath('data.site_url', 'https://example-shop.com')
            ->assertJsonPath('data.sitemap_url', 'https://example-shop.com/sitemap.xml');
    }

    public function test_admin_shop_setting_page_shows_sitemap_input_below_delivery_charges(): void
    {
        config(['app.frontend_url' => 'https://example-shop.com']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.settings.shop-setting'))
            ->assertOk()
            ->assertSeeInOrder(['Delivery Charges', 'Shop Sitemap URL'])
            ->assertSee('name="sitemap_url"', false)
            ->assertSee('https://example-shop.com/sitemap.xml');
    }

    public function test_admin_can_save_custom_sitemap_url_and_api_returns_it(): void
    {
        config(['app.frontend_url' => 'http://localhost:3000']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.settings.shop-setting.update'), [
                'mode' => 'regular',
                'inside_dhaka' => '60',
                'outside_dhaka' => '120',
                'sitemap_url' => 'https://kenarooz.com/sitemap.xml',
            ])
            ->assertRedirect(route('admin.settings.shop-setting'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('delivery_settings', [
            'sitemap_url' => 'https://kenarooz.com/sitemap.xml',
        ]);

        $this->getJson('/api/shop-setting')
            ->assertOk()
            ->assertJsonPath('data.site_url', 'https://kenarooz.com')
            ->assertJsonPath('data.sitemap_url', 'https://kenarooz.com/sitemap.xml');
    }

    public function test_saving_the_default_sitemap_url_keeps_it_dynamic(): void
    {
        config(['app.frontend_url' => 'https://first.example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.settings.shop-setting.update'), [
                'mode' => 'regular',
                'inside_dhaka' => '60',
                'outside_dhaka' => '120',
                'sitemap_url' => 'https://first.example.com/sitemap.xml',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull(DeliverySetting::current()->sitemap_url);

        config(['app.frontend_url' => 'https://second.example.com']);

        $this->getJson('/api/shop-setting')
            ->assertJsonPath('data.sitemap_url', 'https://second.example.com/sitemap.xml');
    }

    public function test_admin_rejects_invalid_sitemap_url(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.settings.shop-setting.update'), [
                'mode' => 'regular',
                'sitemap_url' => 'not-a-url',
            ])
            ->assertSessionHasErrors('sitemap_url');
    }
}
