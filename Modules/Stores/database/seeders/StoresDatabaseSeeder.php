<?php

namespace Modules\Stores\Database\Seeders;

use Illuminate\Database\Seeder;

class StoresDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            StoresSeeder::class,
        ]);
    }
}
