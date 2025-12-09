<?php

namespace Modules\Organiztion\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Organiztion\App\Models\Organization;
use Modules\Setting\Models\City;
use Modules\Setting\Models\Country;
use Modules\Setting\Models\Region;
use Tests\TestCase;

class OrganizationOtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_verify_otp_and_mark_verified(): void
    {
        $country = Country::create(['name' => 'TestCountry', 'key' => '+000']);
        $region = Region::create(['name' => 'TestRegion', 'country_id' => $country->id]);
        $city = City::create(['name' => 'TestCity', 'region_id' => $region->id, 'country_id' => $country->id]);

        $org = Organization::create([
            'account_type' => 'company',
            'full_name' => 'ACME Inc',
            'mobile_number' => '5550001',
            'email' => 'acme@example.com',
            'password' => bcrypt('secret123'),
            'establishment_name' => 'ACME',
            'commercial_registration_number' => 'CRN-001',
            'registration_issue_date' => now()->subYear()->toDateString(),
            'registration_expiry_date' => now()->addYear()->toDateString(),
            'tax_number' => 'TN-001',
            'legal_agent_name' => 'John Agent',
            'region' => 'RegionX',
            'city_id' => $city->id,
            'account_status' => 'pending',
        ]);

        $org->generateAndSendOtp();

        $response = $this->postJson('/api/organization/verify-otp', [
            'mobile_number' => '5550001',
            'otp' => '1234',
        ]);

        $response->assertStatus(200);
        $this->assertTrue($org->fresh()->otp_verified);
    }
}
