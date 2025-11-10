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
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('cod')->default(false);
            $table->boolean('bkash')->default(false);
            $table->boolean('nagad')->default(false);
            $table->boolean('delivery_fee_inside_dhaka_status')->default(false);
            $table->boolean('delivery_fee_outside_dhaka_status')->default(false);
            $table->decimal('delivery_fee_inside_dhaka', 8, 2)->nullable();
            $table->decimal('delivery_fee_outside_dhaka', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
