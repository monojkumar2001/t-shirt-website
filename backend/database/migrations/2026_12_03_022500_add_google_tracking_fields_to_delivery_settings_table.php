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
            $table->string('gtm_container_id')->nullable()->after('sitemap_url');
            $table->string('ga4_measurement_id')->nullable()->after('gtm_container_id');
            $table->string('google_search_console_verification')->nullable()->after('ga4_measurement_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_settings', function (Blueprint $table) {
            $table->dropColumn([
                'gtm_container_id',
                'ga4_measurement_id',
                'google_search_console_verification',
            ]);
        });
    }
};
