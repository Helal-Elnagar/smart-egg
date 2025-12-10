<?php

namespace Modules\Organiztion\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Organiztion\App\Models\Organization;
use Modules\Setting\Models\City;
use Modules\Setting\Models\Country;
use Modules\Setting\Models\Region;
use Tests\TestCase;

class OrganizationLoginApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_blocked_until_approved(): void
    {
        $country = Country::create(['name' => 'TestCountry', 'key' => '+000']);
        $region = Region::create(['name' => 'TestRegion', 'country_id' => $country->id]);
        $city = City::create(['name' => 'TestCity', 'region_id' => $region->id, 'country_id' => $country->id]);

        $org = Organization::create([
            'account_type' => 'company',
            'full_name' => 'ACME Inc',
            'mobile_number' => '5550002',
            'email' => 'acme2@example.com',
            'password' => bcrypt('secret123'),
            'establishment_name' => 'ACME2',
            'commercial_registration_number' => 'CRN-002',
            'registration_issue_date' => now()->subYear()->toDateString(),
            'registration_expiry_date' => now()->addYear()->toDateString(),
            'tax_number' => 'TN-002',
            'legal_agent_name' => 'Jane Agent',
            'region' => 'RegionX',
            'city_id' => $city->id,
            'otp_verified' => true,
            'account_status' => 'pending',
        ]);

        $response = $this->postJson('/api/organization/login', [
            'mobile_number' => '5550002',
            'password' => 'secret123',
        ]);
        $response->assertStatus(403);

        $org->update(['account_status' => 'approved']);

        $response2 = $this->postJson('/api/organization/login', [
            'mobile_number' => '5550002',
            'password' => 'secret123',
        ]);
        $response2->assertStatus(200);
        $response2->assertJsonStructure(['data' => ['token']]);
    }
}
