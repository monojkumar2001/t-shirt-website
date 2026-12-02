<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_settings', function (Blueprint $table) {
            $table->id();
            $table->string('mode', 20)->default('regular'); // regular, specific, free
            $table->decimal('inside_charge', 10, 2)->nullable();
            $table->decimal('outside_charge', 10, 2)->nullable();
            $table->decimal('free_above', 10, 2)->nullable();
            $table->decimal('default_charge', 10, 2)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('delivery_district_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained()->cascadeOnDelete();
            $table->decimal('charge', 10, 2)->default(0);
            $table->timestamps();

            $table->unique('district_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_district_charges');
        Schema::dropIfExists('delivery_settings');
    }
};
