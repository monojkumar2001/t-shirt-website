<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('delivery_settings', function (Blueprint $table) {
            $table->string('business_name')->nullable()->after('telegram_last_connected_at');
            $table->string('business_type')->nullable()->after('business_name');
            $table->string('shop_email')->nullable()->after('business_type');
            $table->string('shop_phone')->nullable()->after('shop_email');
            $table->string('shop_country')->nullable()->after('shop_phone');
            $table->string('shop_address')->nullable()->after('shop_country');
            $table->text('shop_bio')->nullable()->after('shop_address');
            $table->boolean('maintain_stock')->default(true)->after('shop_bio');
            $table->boolean('show_sold_count')->default(true)->after('maintain_stock');
            $table->decimal('vat_percentage', 5, 2)->nullable()->after('show_sold_count');
            $table->text('payment_process_message')->nullable()->after('vat_percentage');
            $table->string('shop_logo_path')->nullable()->after('payment_process_message');
            $table->string('seo_meta_title')->nullable()->after('shop_logo_path');
            $table->text('seo_meta_description')->nullable()->after('seo_meta_title');
            $table->text('seo_meta_keywords')->nullable()->after('seo_meta_description');
            $table->string('seo_meta_image_path')->nullable()->after('seo_meta_keywords');
            $table->string('seo_favicon_path')->nullable()->after('seo_meta_image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_settings', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
