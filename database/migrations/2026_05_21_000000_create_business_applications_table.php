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
        Schema::create('business_applications', function (Blueprint $table) {
            $table->id();
            $table->string('domain_slug')->default('global');
            $table->string('company_name');
            $table->string('business_type');
            $table->string('contact_person');
            $table->string('business_email');
            $table->string('country');
            $table->string('sales_channel');
            $table->string('company_website')->nullable();
            $table->text('brands_carried');
            $table->timestamps();

            $table->foreign('domain_slug')->references('slug')->on('domains')->cascadeOnDelete();
            $table->index('domain_slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_applications');
    }
};
