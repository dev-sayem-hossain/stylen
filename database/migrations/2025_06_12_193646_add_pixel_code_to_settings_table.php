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
        Schema::table('settings', function (Blueprint $table) {
            $table->text('meta_pixel_code')->nullable()->after('site_worktime');
            $table->text('gtm_code')->nullable()->after('meta_pixel_code');
            $table->text('site_description')->nullable()->after('gtm_code');
            $table->text('site_keywords')->nullable()->after('site_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            //
        });
    }
};
