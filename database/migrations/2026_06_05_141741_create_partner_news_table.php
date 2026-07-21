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
        Schema::create('partner_news', function (Blueprint $table) {
            $table->id();
            $table->string('domain_slug')->nullable();
            $table->string('company_name', 255);
            $table->string('title', 255);
            $table->string('subtitle', 255)->nullable();
            $table->string('slug', 255)->unique();
            $table->text('content')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->boolean('featured')->default(false);
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->index('status');
            $table->index('featured');
            $table->timestamps();

            $table->foreign('domain_slug')->references('slug')->on('domains')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_news');
    }
};
