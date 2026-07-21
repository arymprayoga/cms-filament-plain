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
        Schema::table('articles', function (Blueprint $table) {
            $table->index(['domain_slug', 'status', 'published_at'], 'articles_domain_status_published_at_idx');
            $table->index(['domain_slug', 'featured'], 'articles_domain_featured_composite_idx');
            $table->index(['domain_slug', 'slug'], 'articles_domain_slug_composite_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['domain_slug', 'slug'], 'products_domain_slug_composite_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index(['domain_slug', 'featured'], 'categories_domain_featured_composite_idx');
            $table->index(['domain_slug', 'slug'], 'categories_domain_slug_composite_idx');
        });

        Schema::table('kols', function (Blueprint $table) {
            $table->index(['domain_slug', 'is_active', 'sort_order'], 'kols_domain_active_sort_composite_idx');
            $table->index(['domain_slug', 'featured'], 'kols_domain_featured_composite_idx');
        });

        Schema::table('tutorials', function (Blueprint $table) {
            $table->index(['domain_slug', 'is_active', 'sort_order'], 'tutorials_domain_active_sort_composite_idx');
        });

        Schema::table('hero_slides', function (Blueprint $table) {
            $table->index(['domain_slug', 'is_active', 'sort_order'], 'hero_slides_domain_active_sort_composite_idx');
        });

        Schema::table('promotion_banners', function (Blueprint $table) {
            $table->index(['domain_slug', 'is_active', 'sort_order'], 'promotion_banners_domain_active_sort_composite_idx');
        });

        Schema::table('home_sections', function (Blueprint $table) {
            $table->index(['domain_slug', 'is_active', 'sort_order'], 'home_sections_domain_active_sort_composite_idx');
        });

        Schema::table('how_to_guides', function (Blueprint $table) {
            $table->index(['domain_slug', 'status', 'published_at'], 'how_to_guides_domain_status_published_at_idx');
            $table->index(['domain_slug', 'slug'], 'how_to_guides_domain_slug_composite_idx');
        });

        Schema::table('milestones', function (Blueprint $table) {
            $table->index(['domain_slug', 'year'], 'milestones_domain_year_composite_idx');
        });

        Schema::table('email_settings', function (Blueprint $table) {
            $table->index(['domain_slug', 'is_active', 'sort_order'], 'email_settings_domain_active_sort_composite_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_domain_status_published_at_idx');
            $table->dropIndex('articles_domain_featured_composite_idx');
            $table->dropIndex('articles_domain_slug_composite_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_domain_slug_composite_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_domain_featured_composite_idx');
            $table->dropIndex('categories_domain_slug_composite_idx');
        });

        Schema::table('kols', function (Blueprint $table) {
            $table->dropIndex('kols_domain_active_sort_composite_idx');
            $table->dropIndex('kols_domain_featured_composite_idx');
        });

        Schema::table('tutorials', function (Blueprint $table) {
            $table->dropIndex('tutorials_domain_active_sort_composite_idx');
        });

        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropIndex('hero_slides_domain_active_sort_composite_idx');
        });

        Schema::table('promotion_banners', function (Blueprint $table) {
            $table->dropIndex('promotion_banners_domain_active_sort_composite_idx');
        });

        Schema::table('home_sections', function (Blueprint $table) {
            $table->dropIndex('home_sections_domain_active_sort_composite_idx');
        });

        Schema::table('how_to_guides', function (Blueprint $table) {
            $table->dropIndex('how_to_guides_domain_status_published_at_idx');
            $table->dropIndex('how_to_guides_domain_slug_composite_idx');
        });

        Schema::table('milestones', function (Blueprint $table) {
            $table->dropIndex('milestones_domain_year_composite_idx');
        });

        Schema::table('email_settings', function (Blueprint $table) {
            $table->dropIndex('email_settings_domain_active_sort_composite_idx');
        });
    }
};
