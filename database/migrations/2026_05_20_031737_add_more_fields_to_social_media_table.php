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
        Schema::table('social_media', function (Blueprint $table) {
            $table->string('whatsapp_url')->nullable()->after('instagram_url');
            $table->string('wechat_url')->nullable()->after('whatsapp_url');
            $table->string('email')->nullable()->after('wechat_url');
            $table->string('phone')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('social_media', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_url', 'wechat_url', 'email', 'phone']);
        });
    }
};
