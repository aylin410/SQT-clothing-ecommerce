<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->text('about_body')->nullable()->after('free_shipping_threshold');
            $table->text('privacy_policy_body')->nullable()->after('about_body');
        });
    }

    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn(['about_body', 'privacy_policy_body']);
        });
    }
};
