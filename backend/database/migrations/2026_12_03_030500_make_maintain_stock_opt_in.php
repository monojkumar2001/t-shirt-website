<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * "Maintain Stock" is opt-in: it shipped with DB default ON while no
     * product had stock entered, which would mark the whole store sold
     * out. Default OFF — the admin enables it after entering stock.
     */
    public function up(): void
    {
        Schema::table('delivery_settings', function (Blueprint $table) {
            $table->boolean('maintain_stock')->default(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('delivery_settings', function (Blueprint $table) {
            $table->boolean('maintain_stock')->default(true)->change();
        });
    }
};
