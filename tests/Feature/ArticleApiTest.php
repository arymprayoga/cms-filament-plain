<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_article_can_have_subtitle(): void
    {
        $article = Article::factory()->create([
            'subtitle' => 'This is a test subtitle',
            'user_id' => $this->user->id,
        ]);

        $response = $this->getJson("/api/v1/articles/{$article->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $article->id,
                    'title' => $article->title,
                    'subtitle' => 'This is a test subtitle',
                ],
            ]);
    }

    public function test_article_can_be_featured(): void
    {
        // Create article A and set as featured
        $articleA = Article::factory()->create([
            'featured' => true,
            'user_id' => $this->user->id,
        ]);

        // Create article B and set as featured (should unfeature A)
        $articleB = Article::factory()->create([
            'featured' => true,
            'user_id' => $this->user->id,
        ]);

        // Refresh article A from database
        $articleA->refresh();

        // Assert only article B is featured
        $this->assertFalse($articleA->featured);
        $this->assertTrue($articleB->featured);

        // Verify only one featured article exists
        $featuredCount = Article::where('featured', true)->count();
        $this->assertEquals(1, $featuredCount);
    }

    public function test_featured_article_via_api(): void
    {
        $article = Article::factory()->create([
            'subtitle' => 'Featured article subtitle',
            'featured' => true,
            'user_id' => $this->user->id,
        ]);

        $response = $this->getJson("/api/v1/articles/{$article->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $article->id,
                    'subtitle' => 'Featured article subtitle',
                    'featured' => true,
                ],
            ]);
    }

    public function test_create_article_with_subtitle_and_featured(): void
    {
        $data = [
            'title' => 'Test Article',
            'subtitle' => 'Test Subtitle',
            'slug' => 'test-article',
            'content' => 'Test content',
            'status' => 'draft',
            'featured' => true,
            'user_id' => $this->user->id,
        ];

        $response = $this->postJson('/api/v1/articles', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Test Article',
                    'subtitle' => 'Test Subtitle',
                    'featured' => true,
                ],
            ]);

        $this->assertDatabaseHas('articles', [
            'title' => 'Test Article',
            'subtitle' => 'Test Subtitle',
            'featured' => true,
        ]);
    }

    public function test_update_article_with_subtitle_and_featured(): void
    {
        $article = Article::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Original Title',
        ]);

        $data = [
            'title' => 'Updated Title',
            'subtitle' => 'Updated subtitle',
            'slug' => $article->slug,
            'content' => 'Updated content',
            'status' => $article->status,
            'featured' => true,
            'user_id' => $this->user->id,
        ];

        $response = $this->putJson("/api/v1/articles/{$article->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Updated Title',
            'subtitle' => 'Updated subtitle',
            'featured' => true,
        ]);
    }
}
