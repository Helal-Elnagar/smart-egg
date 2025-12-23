<?php

namespace Modules\Setting\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\Setting\Models\Setting;
use Tests\TestCase;

class SettingsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed settings
        Setting::create(['key' => 'phone', 'value' => '+966 50 000 0000']);
        Setting::create(['key' => 'email', 'value' => 'test@example.com']);
        Setting::create(['key' => 'facebook', 'value' => 'https://facebook.com/test']);
        Setting::create(['key' => 'twitter', 'value' => 'https://twitter.com/test']);
    }

    public function test_get_contact_info_endpoint_requires_authentication()
    {
        $response = $this->getJson('/api/settings/contact-info');
        $response->assertStatus(401);
    }

    public function test_get_social_media_endpoint_requires_authentication()
    {
        $response = $this->getJson('/api/settings/social-media');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_get_contact_info()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/settings/contact-info');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'phone',
                    'whatsapp',
                    'email',
                    'support_email',
                    'address',
                    'location',
                    'working_hours',
                ]
            ])
            ->assertJsonPath('data.phone', '+966 50 000 0000')
            ->assertJsonPath('data.email', 'test@example.com');
    }

    public function test_authenticated_user_can_get_social_media()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/settings/social-media');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'facebook',
                    'twitter',
                    'instagram',
                    'linkedin',
                    'youtube',
                    'tiktok',
                    'snapchat',
                    'telegram',
                ]
            ])
            ->assertJsonPath('data.facebook', 'https://facebook.com/test')
            ->assertJsonPath('data.twitter', 'https://twitter.com/test');
    }
}
