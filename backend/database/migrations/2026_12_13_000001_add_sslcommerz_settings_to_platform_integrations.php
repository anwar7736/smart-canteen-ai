<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_integration_settings', function (Blueprint $table) {
            $table->boolean('sslcommerz_settings_configured')->default(false);
            $table->string('sslcommerz_store_id', 100)->nullable();
            $table->text('sslcommerz_store_password')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('platform_integration_settings', function (Blueprint $table) {
            $table->dropColumn([
                'sslcommerz_settings_configured',
                'sslcommerz_store_id',
                'sslcommerz_store_password',
            ]);
        });
    }
};
