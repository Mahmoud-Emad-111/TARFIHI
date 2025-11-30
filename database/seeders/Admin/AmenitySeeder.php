<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\Amenity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $amenities = array(
            array('id' => '1','name' => 'Balcony','slug' => 'balcony','data' => '{"language":{"en":{"name":"Balcony"},"es":{"name":"Balc\\u00f3n"},"ar":{"name":"\\u0634\\u0631\\u0641\\u0629"},"hi":{"name":"\\u092c\\u093e\\u0932\\u0915\\u0928\\u0940"},"fr":{"name":"Balcon"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-07 12:12:07','updated_at' => '2025-03-27 13:42:02'),
            array('id' => '2','name' => 'Fireplace','slug' => 'fireplace','data' => '{"language":{"en":{"name":"Fireplace"},"es":{"name":"Chimenea"},"ar":{"name":"\\u0645\\u062f\\u0641\\u0623\\u0629"},"hi":{"name":"\\u092b\\u093e\\u092f\\u0930\\u092a\\u094d\\u0932\\u0947\\u0938"},"fr":{"name":"Chemin\\u00e9e"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-07 12:12:24','updated_at' => '2025-03-27 13:41:37'),
            array('id' => '3','name' => 'Basement','slug' => 'basement','data' => '{"language":{"en":{"name":"Basement"},"es":{"name":"S\\u00f3tano"},"ar":{"name":"\\u0642\\u0628\\u0648"},"hi":{"name":"\\u0924\\u0939\\u0916\\u093e\\u0928\\u093e"},"fr":{"name":"Sous-sol"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-07 12:22:53','updated_at' => '2025-03-27 13:41:08'),
            array('id' => '4','name' => 'Dining room','slug' => 'dining-room','data' => '{"language":{"en":{"name":"Dining room"},"es":{"name":"Comedor"},"ar":{"name":"\\u063a\\u0631\\u0641\\u0629 \\u0627\\u0644\\u0637\\u0639\\u0627\\u0645"},"hi":{"name":"\\u092d\\u094b\\u091c\\u0928 \\u0915\\u0915\\u094d\\u0937"},"fr":{"name":"Salle \\u00e0 manger"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-07 12:23:03','updated_at' => '2025-03-27 13:40:43'),
            array('id' => '5','name' => 'Cooling','slug' => 'cooling','data' => '{"language":{"en":{"name":"Cooling"},"es":{"name":"Aire Acondicionado"},"ar":{"name":"\\u062a\\u0643\\u064a\\u064a\\u0641"},"hi":{"name":"\\u0915\\u0942\\u0932\\u093f\\u0902\\u0917"},"fr":{"name":"Climatisation"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-07 12:23:14','updated_at' => '2025-03-27 13:40:09'),
            array('id' => '6','name' => 'Dishwasher','slug' => 'dishwasher','data' => '{"language":{"en":{"name":"Dishwasher"},"es":{"name":"Lavavajillas"},"ar":{"name":"\\u063a\\u0633\\u0627\\u0644\\u0629 \\u0635\\u062d\\u0648\\u0646"},"hi":{"name":"\\u0921\\u093f\\u0936\\u0935\\u0949\\u0936\\u0930"},"fr":{"name":"Lave-vaisselle"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-07 12:23:24','updated_at' => '2025-03-27 13:39:41')
          );
  
        Amenity::insert($amenities);
    }
}
