<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Nwidart\Modules\Facades\Module;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $enabledModules = Module::allEnabled();

        foreach ($enabledModules as $module) {
            $this->command->call('module:seed', ['module' => $module->getName()]);
        }
    }
}
