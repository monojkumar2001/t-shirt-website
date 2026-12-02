<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_code')->nullable()->unique()->after('slug');
            $table->unsignedInteger('buy_price_cents')->nullable()->after('price_cents');
            $table->unsignedInteger('old_price_cents')->nullable()->after('buy_price_cents');
            // price_cents is the current price
            $table->unsignedInteger('stock_quantity')->default(0)->after('old_price_cents');
            $table->unsignedInteger('sold_count')->default(0)->after('stock_quantity');
            $table->string('warranty')->nullable()->after('sold_count');
            $table->text('return_policy')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('delivery_time')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_keywords')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['product_code']);
            $table->dropColumn([
                'product_code',
                'buy_price_cents',
                'old_price_cents',
                'stock_quantity',
                'sold_count',
                'warranty',
                'return_policy',
                'whatsapp_number',
                'delivery_time',
                'seo_title',
                'seo_description',
                'seo_keywords',
            ]);
        });
    }
};
