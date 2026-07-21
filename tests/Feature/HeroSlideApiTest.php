<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroSlideApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_slides_list_only_active(): void
    {
        HeroSlide::factory()->create(['is_active' => true, 'sort_order' => 1]);
        HeroSlide::factory()->create(['is_active' => false, 'sort_order' => 2]);
        HeroSlide::factory()->create(['is_active' => true, 'sort_order' => 3]);

        $response = $this->getJson('/api/v1/hero-slides');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'slug',
                        'sort_order',
                        'is_active',
                    ],
                ],
                'links',
                'meta',
            ]);

        // Should only return active slides
        $data = $response->json('data');
        $this->assertCount(2, $data);
        foreach ($data as $slide) {
            $this->assertTrue($slide['is_active']);
        }
    }

    public function test_hero_slides_ordered_by_sort_order(): void
    {
        HeroSlide::factory()->create(['sort_order' => 3, 'is_active' => true]);
        HeroSlide::factory()->create(['sort_order' => 1, 'is_active' => true]);
        HeroSlide::factory()->create(['sort_order' => 2, 'is_active' => true]);

        $response = $this->getJson('/api/v1/hero-slides');

        $response->assertStatus(200);

        $data = $response->json('data');
        $this->assertEquals(1, $data[0]['sort_order']);
        $this->assertEquals(2, $data[1]['sort_order']);
        $this->assertEquals(3, $data[2]['sort_order']);
    }

    public function test_hero_slide_can_be_created(): void
    {
        $data = [
            'title' => 'Test Hero Slide',
            'slug' => 'test-hero-slide-123',
            'description' => 'A test hero slide description',
            'link' => 'https://example.com',
            'button_text' => 'Learn More',
            'sort_order' => 1,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/v1/hero-slides', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Test Hero Slide',
                    'slug' => 'test-hero-slide-123',
                    'description' => 'A test hero slide description',
                    'link' => 'https://example.com',
                    'button_text' => 'Learn More',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
            ]);

        $this->assertDatabaseHas('hero_slides', [
            'title' => 'Test Hero Slide',
            'slug' => 'test-hero-slide-123',
            'sort_order' => 1,
        ]);
    }

    public function test_hero_slide_shows_media_url(): void
    {
        $heroSlide = HeroSlide::factory()->create([
            'title' => 'Media Test Hero Slide',
            'is_active' => true,
        ]);

        // Create a test image file
        $testImagePath = sys_get_temp_dir().'/test-image-'.uniqid().'.jpg';
        $image = imagecreatetruecolor(150, 150);
        imagejpeg($image, $testImagePath);
        imagedestroy($image);

        // Add media to the hero slide
        $heroSlide->addMedia($testImagePath)
            ->toMediaCollection('featured_image');

        $response = $this->getJson("/api/v1/hero-slides/{$heroSlide->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'featured_image_url',
                ],
            ]);

        // Verify featured_image_url has a value
        $data = $response->json('data');
        $this->assertNotEmpty($data['featured_image_url']);
    }

    public function test_hero_slide_can_be_updated(): void
    {
        $heroSlide = HeroSlide::factory()->create([
            'title' => 'Original Title',
            'is_active' => true,
        ]);

        $data = [
            'title' => 'Updated Title',
            'slug' => $heroSlide->slug,
            'description' => 'New description',
            'link' => 'https://example.com/updated',
            'button_text' => 'Shop Now',
            'sort_order' => 5,
            'is_active' => false,
        ];

        $response = $this->putJson("/api/v1/hero-slides/{$heroSlide->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('hero_slides', [
            'id' => $heroSlide->id,
            'title' => 'Updated Title',
            'sort_order' => 5,
            'is_active' => false,
        ]);
    }

    public function test_hero_slide_can_be_deleted(): void
    {
        $heroSlide = HeroSlide::factory()->create();

        $response = $this->deleteJson("/api/v1/hero-slides/{$heroSlide->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('hero_slides', [
            'id' => $heroSlide->id,
        ]);
    }

    public function test_inactive_hero_slide_not_shown_in_list_but_can_be_fetched_directly(): void
    {
        $heroSlide = HeroSlide::factory()->create([
            'is_active' => false,
            'sort_order' => 1,
        ]);

        // Should not appear in list
        $listResponse = $this->getJson('/api/v1/hero-slides');
        $listData = $listResponse->json('data');
        $this->assertCount(0, $listData);

        // But can be fetched directly
        $showResponse = $this->getJson("/api/v1/hero-slides/{$heroSlide->id}");
        $showResponse->assertStatus(200);
        $showData = $showResponse->json('data');
        $this->assertEquals($heroSlide->id, $showData['id']);
    }
}
