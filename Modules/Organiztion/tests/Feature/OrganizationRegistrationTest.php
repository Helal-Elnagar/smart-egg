<?php

namespace Modules\Organiztion\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_all_fields(): void
    {
        $response = $this->postJson('/api/organization/register', []);
        $response->assertStatus(422);
        $response->assertJsonStructure(['errors']);
    }
}
