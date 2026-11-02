<?php

namespace Tests\Feature;

use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComingSoonTest extends TestCase
{
    use RefreshDatabase;

    public function test_coming_soon_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Bogura');
        $response->assertSee('Countdown Initiated');
        $response->assertSee('Notify Me');
    }

    public function test_visitor_can_subscribe_for_early_access(): void
    {
        $response = $this->postJson('/subscribe', [
            'email' => 'earlytester@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertDatabaseHas('subscribers', [
            'email' => 'earlytester@example.com',
        ]);
    }

    public function test_duplicate_email_shows_friendly_notice(): void
    {
        Subscriber::create([
            'email' => 'existing@example.com',
            'status' => 'active',
        ]);

        $response = $this->postJson('/subscribe', [
            'email' => 'existing@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'info',
        ]);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $response = $this->postJson('/subscribe', [
            'email' => 'not-an-email',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }
}
