<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Build Modern Websites with Ease',
                'description' => 'Create stunning content-driven applications with our powerful headless CMS and beautiful admin panel.',
                'link' => '/features',
                'button_text' => 'Explore Features',
                'sort_order' => 1,
                'is_active' => true,
                'slug' => 'build-modern-websites',
            ],
            [
                'title' => 'Lightning Fast API Performance',
                'description' => 'Versioned RESTful endpoints deliver your content at blazing speeds. Built with Laravel 13 for maximum efficiency.',
                'link' => '/docs/api',
                'button_text' => 'View Documentation',
                'sort_order' => 2,
                'is_active' => true,
                'slug' => 'lightning-fast-api',
            ],
            [
                'title' => 'Beautiful Admin Experience',
                'description' => 'Manage all your content through an intuitive Filament 5 admin panel. No coding required for day-to-day operations.',
                'link' => '/demo',
                'button_text' => 'Try Demo',
                'sort_order' => 3,
                'is_active' => true,
                'slug' => 'beautiful-admin',
            ],
            [
                'title' => 'Media Management Made Simple',
                'description' => 'Upload, optimize, and serve images with automatic conversions. Powered by Spatie Media Library.',
                'link' => '/features/media',
                'button_text' => 'Learn More',
                'sort_order' => 4,
                'is_active' => true,
                'slug' => 'media-management-simple',
            ],
            [
                'title' => 'Scale Without Limits',
                'description' => 'Built for growth from day one. Redis caching, queue monitoring with Horizon, and Pulse-powered insights.',
                'link' => '/pricing',
                'button_text' => 'Get Started',
                'sort_order' => 5,
                'is_active' => true,
                'slug' => 'scale-without-limits',
            ],
            [
                'title' => 'Developer-First Approach',
                'description' => 'API-first architecture means you build the frontend your way. React, Vue, Svelte - bring your own stack.',
                'link' => '/docs',
                'button_text' => 'Start Building',
                'sort_order' => 6,
                'is_active' => true,
                'slug' => 'developer-first',
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::create(array_merge($slide, ['domain_slug' => 'global']));
        }
    }
}
