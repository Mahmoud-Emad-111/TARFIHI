<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\AppOnboardScreens;
use Illuminate\Database\Seeder;

class OnboardScreenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* `check_handiman`.`app_onboard_screens` */
        $app_onboard_screens = array(
            array('id' => '1','title' => 'Buy Sell Real Estate Platform','sub_title' => 'A Buy-Sell Real Estate Platform connects buyers and sellers, making property transactions seamless and efficient. It provides listings, pricing, and negotiation tools for a smooth real estate experience.','image' => 'seeder/onboard-screen.webp','status' => '1','last_edit_by' => '1','created_at' => '2023-11-11 15:31:45','updated_at' => '2024-02-28 16:43:33'),
        );

        AppOnboardScreens::insert($app_onboard_screens);
    }
}
