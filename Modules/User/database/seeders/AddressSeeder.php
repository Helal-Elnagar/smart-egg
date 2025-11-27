<?php

namespace Modules\User\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Setting\Models\District;
use Modules\Setting\Models\Region;
use Modules\User\Models\Address;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Static address names
        $addressNames = [
            'Home Address',
            'Work Address',
            'Main Office',
            'Secondary Office',
            'Family House',
            'Apartment',
        ];

        $users = User::all();
        $addressIndex = 0;

        $users->each(function ($user) use ($addressNames, &$addressIndex) {
            // Create 3-4 addresses per user
            $addressCount = rand(3, 4);

            for ($i = 0; $i < $addressCount; $i++) {
                $region = Region::where('country_id', 2)->inRandomOrder()->first();

                if (! $region) {
                    continue;
                }

                $city = $region->cities->random();

                $district = District::where('city_id', $city->id)->inRandomOrder()->first();

                if (! $district) {
                    continue;
                }

                // Use static address names in rotation
                $addressName = $addressNames[$addressIndex % count($addressNames)];
                $addressIndex++;

                $user->address()->create([
                    'name' => $addressName,
                    'region_id' => $region->id,
                    'city_id' => $city->id,
                    'district_id' => $district->id,
                    'latitude' => '31.'.rand(10000, 99999),
                    'longitude' => '21.'.rand(10000, 99999),
                    'is_default' => $i === 0, // First address is default
                ]);
            }
        });

        $this->command->info('Created addresses for '.$users->count().' users');
    }
}
