<?php

namespace Database\Seeders;

use Exception;
use Illuminate\Database\Seeder;
use Database\Seeders\Update\AppSettingsSeeder;
use Database\Seeders\Admin\SectionHasPageSeeder;
use Database\Seeders\Update\BasicSettingsSeeder;

class UpdateFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {
        //version Update Seeders
        $this->call([
            AppSettingsSeeder::class,
            BasicSettingsSeeder::class,
            SectionHasPageSeeder::class,
        ]);
    }
}
