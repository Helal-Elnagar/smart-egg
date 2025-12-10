<?php

namespace Modules\Organiztion\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrganizationFileValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejects_invalid_file_types(): void
    {
        Storage::fake('media');
        $payload = [
            'account_type' => 'company',
            'full_name' => 'ACME Inc',
            'mobile_number' => '5550010',
            'email' => 'acme10@example.com',
            'password' => 'secret123',
            'establishment_name' => 'ACME',
            'commercial_registration_number' => 'CRN-010',
            'registration_issue_date' => now()->subYear()->toDateString(),
            'registration_expiry_date' => now()->addYear()->toDateString(),
            'tax_number' => 'TN-010',
            'legal_agent_name' => 'Agent Z',
            'region' => 'RegionX',
            'city' => 'CityY',
            'establishment_logo' => UploadedFile::fake()->create('logo.txt', 10, 'text/plain'),
            'commercial_registration_image' => UploadedFile::fake()->create('cr.bin', 10, 'application/octet-stream'),
            'agency_document_image' => UploadedFile::fake()->create('doc.bin', 10, 'application/octet-stream'),
        ];

        $response = $this->postJson('/api/organization/register', $payload);
        $response->assertStatus(422);
        $response->assertJsonStructure(['errors' => ['establishment_logo', 'commercial_registration_image', 'agency_document_image']]);
    }
}
