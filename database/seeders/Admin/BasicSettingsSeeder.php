<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\BasicSettings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BasicSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            'site_name'         => "Adestate",
            'site_title'        => "Buy Sell Real Estate Platform",
            'base_color'        => "#234DD4",
            'secondary_color'   => "#262626",
            'otp_exp_seconds'   => "3600",
            'timezone'          => "Asia/Dhaka",
            'broadcast_config'  => [
                "method" => "pusher",
                "app_id" => "1574360",
                "primary_key" => "971ccaa6176db78407bf",
                "secret_key" => "a30a6f1a61b97eb8225a",
                "cluster" => "ap2"
            ],
            'push_notification_config'  => [
                "method" => "pusher",
                "instance_id" => "255ae045-4995-4b74-9caf-b9b5101780df",
                "primary_key" => "CDBB1D7FC33B562C63019647D3076998A14B97B251F651CB72B3934E49114200"
            ],
            'kyc_verification'  => true,
            'mail_config'       => [
                "method" => "smtp",
                "host" => "appdevs.team",
                "port" => "465",
                "encryption" => "ssl",
                "username" => "system@appdevs.net",
                "password" => "QP2fsLk?80Ac",
                "from" => "system@appdevs.net",
                "app_name" => "Adestate",
            ],
            'email_verification' => true,
            'user_registration'  => true,
            'agree_policy'       => true,
            'email_notification' => true,
            'site_logo_dark'     => "seeder/white-logo.webp",
            'site_logo'          => "seeder/dark-logo.webp",
            'site_fav_dark'      => "seeder/dark-fav.webp",
            'site_fav'           => "seeder/white-fav.webp",
            'web_version'        => "1.2.0",
            'admin_version'      => "2.5.0",
            'admin_prefix'       => "admin",
        ];

        BasicSettings::firstOrCreate($data);
    }
}
