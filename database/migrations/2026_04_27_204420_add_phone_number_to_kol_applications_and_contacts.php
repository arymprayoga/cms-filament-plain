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
        Schema::table('kol_applications', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('email');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kol_applications', function (Blueprint $table) {
            $table->dropColumn('phone_number');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('phone_number');
        });
    }
};
