<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('platform_password_reset_at')->nullable();
        });

        Schema::table('email_otp_verification', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('email_otp_verification')->whereNull('tenant_id')->delete();
        Schema::table('email_otp_verification', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('platform_password_reset_at');
        });
    }
};
