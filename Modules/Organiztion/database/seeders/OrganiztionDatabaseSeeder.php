<?php

namespace Modules\Organiztion\Database\Seeders;

use Illuminate\Database\Seeder;

class OrganiztionDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            OrganizationsSeeder::class,
        ]);
    }
}
