<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // VAT actually charged on this order (from the admin VAT %
            // setting at order time), so invoices stay correct even if
            // the rate changes later.
            $table->decimal('vat', 12, 2)->default(0)->after('discount');
            $table->decimal('vat_rate', 5, 2)->nullable()->after('vat');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['vat', 'vat_rate']);
        });
    }
};
