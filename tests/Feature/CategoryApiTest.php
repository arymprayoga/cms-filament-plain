<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_list_paginated(): void
    {
        Category::factory(20)->create();

        $response = $this->getJson('/api/v1/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'featured',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_category_can_be_created(): void
    {
        $data = [
            'name' => 'Technology',
            'slug' => 'technology',
            'description' => 'Tech related content',
            'featured' => true,
        ];

        $response = $this->postJson('/api/v1/categories', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Technology',
                    'slug' => 'technology',
                    'description' => 'Tech related content',
                    'featured' => true,
                ],
            ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Technology',
            'slug' => 'technology',
            'featured' => true,
        ]);
    }

    public function test_category_shows_media_urls(): void
    {
        $category = Category::factory()->create([
            'name' => 'Design',
        ]);

        // Create a test image file
        $testImagePath = sys_get_temp_dir().'/test-image-'.uniqid().'.jpg';
        $image = imagecreatetruecolor(150, 150);
        imagejpeg($image, $testImagePath);
        imagedestroy($image);

        // Add media to the category
        $category->addMedia($testImagePath)
            ->toMediaCollection('featured_image');

        $response = $this->getJson("/api/v1/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'featured_image_url',
                    'cover_image_url',
                ],
            ]);

        // Verify featured_image_url has a value
        $data = $response->json('data');
        $this->assertNotEmpty($data['featured_image_url']);
    }

    public function test_multiple_categories_can_be_featured(): void
    {
        $categoryA = Category::factory()->create(['featured' => true]);
        $categoryB = Category::factory()->create(['featured' => true]);
        $categoryC = Category::factory()->create(['featured' => true]);

        // Refresh all to ensure state is current
        $categoryA->refresh();
        $categoryB->refresh();
        $categoryC->refresh();

        $this->assertTrue($categoryA->featured);
        $this->assertTrue($categoryB->featured);
        $this->assertTrue($categoryC->featured);

        // Verify all three are still featured (no auto-unfeature)
        $featuredCount = Category::where('featured', true)->count();
        $this->assertEquals(3, $featuredCount);
    }

    public function test_category_can_be_updated(): void
    {
        $category = Category::factory()->create([
            'name' => 'Original Name',
        ]);

        $data = [
            'name' => 'Updated Name',
            'slug' => $category->slug,
            'description' => 'New description',
            'featured' => true,
        ];

        $response = $this->putJson("/api/v1/categories/{$category->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Name',
            'description' => 'New description',
            'featured' => true,
        ]);
    }

    public function test_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $response = $this->deleteJson("/api/v1/categories/{$category->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }
}
