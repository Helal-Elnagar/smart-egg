<?php

namespace Modules\Organiztion\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Organiztion\App\Models\Organization;
use Modules\Organiztion\App\Repositories\OrganizationRepository;
use Modules\Organiztion\App\Services\OrganizationService;
use Modules\Setting\Models\City;
use Modules\Setting\Models\Country;
use Modules\Setting\Models\Region;
use Tests\TestCase;

class OrganizationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_status_changes_value(): void
    {
        $country = Country::create(['name' => 'TestCountry', 'key' => '+000']);
        $region = Region::create(['name' => 'TestRegion', 'country_id' => $country->id]);
        $city = City::create(['name' => 'TestCity', 'region_id' => $region->id, 'country_id' => $country->id]);

        $org = Organization::create([
            'account_type' => 'company',
            'full_name' => 'ACME Inc',
            'mobile_number' => '5550020',
            'email' => 'acme20@example.com',
            'password' => bcrypt('secret123'),
            'establishment_name' => 'ACME',
            'commercial_registration_number' => 'CRN-020',
            'registration_issue_date' => now()->subYear()->toDateString(),
            'registration_expiry_date' => now()->addYear()->toDateString(),
            'tax_number' => 'TN-020',
            'legal_agent_name' => 'Agent Y',
            'region_id' => $region->id,
            'city_id' => $city->id,
            'account_status' => 'pending',
        ]);

        $notificationService = $this->createMock(OrderNotificationService::class);
        $service = new OrganizationService(new OrganizationRepository(new Organization), $notificationService);

        $ok = $service->updateStatus($org->id, 'approved');

        $this->assertTrue($ok);
        $this->assertEquals('approved', $org->fresh()->account_status);
    }
}
