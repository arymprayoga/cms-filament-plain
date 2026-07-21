<?php

namespace Tests\Feature\Filament;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArticlesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create the admin role
        Role::create(['name' => 'admin']);
    }

    /**
     * Test the articles index page is accessible to admins.
     */
    public function test_articles_index_page_is_accessible_to_admins(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/articles');

        $response->assertStatus(200);
    }

    /**
     * Test the articles edit page is accessible to admins.
     */
    public function test_articles_edit_page_is_accessible_to_admins(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $article = Article::factory()->create([
            'user_id' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get("/admin/articles/{$article->id}/edit");

        $response->assertStatus(200);
    }

    /**
     * Test the articles index page is not accessible to guests.
     */
    public function test_articles_index_page_is_not_accessible_to_guests(): void
    {
        $response = $this->get('/admin/articles');

        $response->assertRedirect('/admin/login');
    }
}
