<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_list_paginated(): void
    {
        Product::factory(20)->create();

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'slug',
                        'description',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_product_can_be_created(): void
    {
        $categories = Category::factory(2)->create();

        $data = [
            'title' => 'Test Product',
            'slug' => 'test-product-123',
            'description' => 'A test product description',
            'categories' => $categories->pluck('id')->toArray(),
        ];

        $response = $this->postJson('/api/v1/products', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Test Product',
                    'slug' => 'test-product-123',
                    'description' => 'A test product description',
                ],
            ]);

        $this->assertDatabaseHas('products', [
            'title' => 'Test Product',
            'slug' => 'test-product-123',
        ]);

        $this->assertDatabaseCount('category_product', 2);
    }

    public function test_product_shows_media_urls(): void
    {
        $product = Product::factory()->create([
            'title' => 'Media Test Product',
        ]);

        // Create a test image file
        $testImagePath = sys_get_temp_dir().'/test-image-'.uniqid().'.jpg';
        $image = imagecreatetruecolor(150, 150);
        imagejpeg($image, $testImagePath);
        imagedestroy($image);

        // Add media to the product
        $product->addMedia($testImagePath)
            ->toMediaCollection('featured_image');

        // Add gallery images
        for ($i = 0; $i < 3; $i++) {
            $galleryImagePath = sys_get_temp_dir().'/test-gallery-'.$i.uniqid().'.jpg';
            $galleryImage = imagecreatetruecolor(150, 150);
            imagejpeg($galleryImage, $galleryImagePath);
            imagedestroy($galleryImage);

            $product->addMedia($galleryImagePath)
                ->toMediaCollection('gallery');
        }

        $response = $this->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'featured_image_url',
                    'gallery_images_url',
                ],
            ]);

        // Verify featured_image_url has a value
        $data = $response->json('data');
        $this->assertNotEmpty($data['featured_image_url']);
        $this->assertIsArray($data['gallery_images_url']);
        $this->assertCount(3, $data['gallery_images_url']);
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::factory()->create([
            'title' => 'Original Title',
        ]);

        $categories = Category::factory(2)->create();

        $data = [
            'title' => 'Updated Title',
            'slug' => $product->slug,
            'description' => 'New description',
            'categories' => $categories->pluck('id')->toArray(),
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'title' => 'Updated Title',
            'description' => 'New description',
        ]);

        $this->assertDatabaseCount('category_product', 2);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_categories_sync_on_update(): void
    {
        $product = Product::factory()->create();
        $initialCategories = Category::factory(2)->create();
        $newCategories = Category::factory(3)->create();

        // Attach initial categories
        $product->categories()->attach($initialCategories->pluck('id'));

        $this->assertDatabaseCount('category_product', 2);

        // Update with new categories (should sync, not add)
        $data = [
            'title' => $product->title,
            'slug' => $product->slug,
            'description' => $product->description,
            'categories' => $newCategories->pluck('id')->toArray(),
        ];

        $this->putJson("/api/v1/products/{$product->id}", $data);

        // Should have 3 categories now (sync replaced the 2 initial ones)
        $this->assertDatabaseCount('category_product', 3);

        // Verify the new categories are attached
        foreach ($newCategories as $category) {
            $this->assertDatabaseHas('category_product', [
                'product_id' => $product->id,
                'category_id' => $category->id,
            ]);
        }
    }
}
