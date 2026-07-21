<?php

namespace Tests\Feature;

use App\Models\Milestone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MilestoneApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_milestones_list_paginated(): void
    {
        Milestone::factory(20)->create();

        $response = $this->getJson('/api/v1/milestones');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'slug',
                        'year',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_milestones_ordered_by_year(): void
    {
        Milestone::factory()->create(['year' => 2010]);
        Milestone::factory()->create(['year' => 2005]);
        Milestone::factory()->create(['year' => 2020]);

        $response = $this->getJson('/api/v1/milestones');

        $response->assertStatus(200);

        $data = $response->json('data');
        $this->assertEquals(2005, $data[0]['year']);
        $this->assertEquals(2010, $data[1]['year']);
        $this->assertEquals(2020, $data[2]['year']);
    }

    public function test_milestone_can_be_created(): void
    {
        $data = [
            'title' => 'Test Milestone',
            'slug' => 'test-milestone-123',
            'year' => 2020,
            'description' => 'A test milestone description',
            'featured' => true,
        ];

        $response = $this->postJson('/api/v1/milestones', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Test Milestone',
                    'slug' => 'test-milestone-123',
                    'year' => 2020,
                    'description' => 'A test milestone description',
                    'featured' => true,
                ],
            ]);

        $this->assertDatabaseHas('milestones', [
            'title' => 'Test Milestone',
            'slug' => 'test-milestone-123',
            'year' => 2020,
        ]);
    }

    public function test_milestone_shows_media_url(): void
    {
        $milestone = Milestone::factory()->create([
            'title' => 'Media Test Milestone',
        ]);

        // Create a test image file
        $testImagePath = sys_get_temp_dir().'/test-image-'.uniqid().'.jpg';
        $image = imagecreatetruecolor(150, 150);
        imagejpeg($image, $testImagePath);
        imagedestroy($image);

        // Add media to the milestone
        $milestone->addMedia($testImagePath)
            ->toMediaCollection('featured_image');

        $response = $this->getJson("/api/v1/milestones/{$milestone->id}");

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

    public function test_single_featured_enforcement(): void
    {
        $milestoneA = Milestone::factory()->create(['featured' => true]);
        $milestoneB = Milestone::factory()->create(['featured' => false]);

        $this->assertTrue($milestoneA->featured);
        $this->assertFalse($milestoneB->featured);

        // Set milestoneB to featured
        $milestoneB->featured = true;
        $milestoneB->save();

        // Refresh both to ensure state is current
        $milestoneA->refresh();
        $milestoneB->refresh();

        // milestoneA should now be unfeatured
        $this->assertFalse($milestoneA->featured);
        $this->assertTrue($milestoneB->featured);

        // Verify only one featured in database
        $featuredCount = Milestone::where('featured', true)->count();
        $this->assertEquals(1, $featuredCount);
    }

    public function test_milestone_can_be_updated(): void
    {
        $milestone = Milestone::factory()->create([
            'title' => 'Original Title',
        ]);

        $data = [
            'title' => 'Updated Title',
            'slug' => $milestone->slug,
            'year' => 2025,
            'description' => 'New description',
            'featured' => true,
        ];

        $response = $this->putJson("/api/v1/milestones/{$milestone->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('milestones', [
            'id' => $milestone->id,
            'title' => 'Updated Title',
            'year' => 2025,
            'description' => 'New description',
        ]);
    }

    public function test_milestone_can_be_deleted(): void
    {
        $milestone = Milestone::factory()->create();

        $response = $this->deleteJson("/api/v1/milestones/{$milestone->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('milestones', [
            'id' => $milestone->id,
        ]);
    }
}
