<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $plans = array(
            array('id' => '1','type' => '{"language":{"en":{"type":"Free Pack"},"es":{"type":"Paquete Gratis"},"ar":{"type":"\\u0627\\u0644\\u0628\\u0627\\u0642\\u0629 \\u0627\\u0644\\u0645\\u062c\\u0627\\u0646\\u064a\\u0629"},"hi":{"type":"\\u092e\\u0941\\u092b\\u094d\\u0924 \\u092a\\u0948\\u0915"},"fr":{"type":"Pack Gratuit"}}}','slug' => 'free-pack','tag' => '0','price' => '0.00000000','expiration_date' => '0','expiration_day' => 'm','property_listing' => '10','listings' => '15','featured_property' => '5','status' => '1','created_at' => '2024-08-07 03:41:21','updated_at' => '2025-03-27 13:24:35'),
            array('id' => '2','type' => '{"language":{"en":{"type":"Standard Pack"},"es":{"type":"Paquete Est\\u00e1ndar"},"ar":{"type":"\\u0627\\u0644\\u0628\\u0627\\u0642\\u0629 \\u0627\\u0644\\u0642\\u064a\\u0627\\u0633\\u064a\\u0629"},"hi":{"type":"\\u0938\\u094d\\u091f\\u0948\\u0902\\u0921\\u0930\\u094d\\u0921 \\u092a\\u0948\\u0915"},"fr":{"type":"Pack Standard"}}}','slug' => 'standard-pack','tag' => '1','price' => '30.00000000','expiration_date' => '15','expiration_day' => 'd','property_listing' => '30','listings' => '40','featured_property' => '10','status' => '1','created_at' => '2024-08-07 05:13:12','updated_at' => '2025-03-27 13:25:32'),
            array('id' => '3','type' => '{"language":{"en":{"type":"Premium Pack"},"es":{"type":"Paquete Premium"},"ar":{"type":"\\u0627\\u0644\\u0628\\u0627\\u0642\\u0629 \\u0627\\u0644\\u0645\\u0645\\u064a\\u0632\\u0629"},"hi":{"type":"\\u092a\\u094d\\u0930\\u0940\\u092e\\u093f\\u092f\\u092e \\u092a\\u0948\\u0915"},"fr":{"type":"Pack Premium"}}}','slug' => 'premium-pack','tag' => '0','price' => '80.00000000','expiration_date' => '1','expiration_day' => 'm','property_listing' => '50','listings' => '80','featured_property' => '20','status' => '1','created_at' => '2024-08-07 05:15:31','updated_at' => '2025-03-27 13:25:32')
          );


        Plan::insert($plans);
    }
}
