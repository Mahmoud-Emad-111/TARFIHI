<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\Category;
use App\Models\Admin\SubCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $categories = array(
            array('id' => '1','name' => 'Apartment','slug' => 'apartment','data' => '{"language":{"en":{"name":"Apartment"},"es":{"name":"Apartamento"},"ar":{"name":"\\u0634\\u0642\\u0629"},"hi":{"name":"\\u0905\\u092a\\u093e\\u0930\\u094d\\u091f\\u092e\\u0947\\u0902\\u091f"},"fr":{"name":"Appartement"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-06 12:01:36','updated_at' => '2025-03-27 13:28:32'),
            array('id' => '2','name' => 'Bar/cafe','slug' => 'barcafe','data' => '{"language":{"en":{"name":"Bar\\/cafe"},"es":{"name":"Bar\\/caf\\u00e9"},"ar":{"name":"\\u0628\\u0627\\u0631\\/\\u0645\\u0642\\u0647\\u0649"},"hi":{"name":"\\u092c\\u093e\\u0930\\/\\u0915\\u0948\\u092b\\u0947"},"fr":{"name":"Bar\\/caf\\u00e9"}}}','admin_id' => '1','status' => '1','created_at' => '2024-08-06 12:01:49','updated_at' => '2025-03-27 13:28:13'),
            array('id' => '3','name' => 'Office','slug' => 'office','data' => '{"language":{"en":{"name":"Office"},"es":{"name":"Oficina"},"ar":{"name":"\\u0645\\u0643\\u062a\\u0628"},"hi":{"name":"\\u0915\\u093e\\u0930\\u094d\\u092f\\u093e\\u0932\\u092f"},"fr":{"name":"Bureau"}}}','admin_id' => '1','status' => '1','created_at' => '2025-01-01 06:11:54','updated_at' => '2025-03-27 13:27:44'),
            array('id' => '4','name' => 'Residential','slug' => 'residential','data' => '{"language":{"en":{"name":"Residential"},"es":{"name":"Residencial"},"ar":{"name":"\\u0633\\u0643\\u0646\\u064a"},"hi":{"name":"\\u0906\\u0935\\u093e\\u0938\\u0940\\u092f"},"fr":{"name":"R\\u00e9sidentiel"}}}','admin_id' => '1','status' => '1','created_at' => '2025-01-01 06:14:28','updated_at' => '2025-03-27 13:27:16')
          );
  
  

        Category::insert($categories);



        $sub_categories = array(
            array('id' => '1','category_id' => '3','admin_id' => '1','name' => 'Private Office','slug' => 'private-office','data' => '{"language":{"en":{"name":"Private Office"},"es":{"name":"Oficina Privada"},"ar":{"name":"\\u0645\\u0643\\u062a\\u0628 \\u062e\\u0627\\u0635"},"hi":{"name":"\\u0928\\u093f\\u091c\\u0940 \\u0915\\u093e\\u0930\\u094d\\u092f\\u093e\\u0932\\u092f"},"fr":{"name":"Bureau Priv\\u00e9"}}}','status' => '1','created_at' => '2024-08-06 12:08:24','updated_at' => '2025-03-27 13:38:03'),
            array('id' => '2','category_id' => '2','admin_id' => '1','name' => 'Cafetería','slug' => 'cafeteria','data' => '{"language":{"en":{"name":"Cafeter\\u00eda"},"es":{"name":"Cafeter\\u00eda"},"ar":{"name":"\\u0645\\u0642\\u0647\\u0649"},"hi":{"name":"\\u0915\\u0949\\u092b\\u0940 \\u0936\\u0949\\u092a"},"fr":{"name":"Caf\\u00e9"}}}','status' => '1','created_at' => '2024-08-06 12:20:53','updated_at' => '2025-03-27 13:37:33'),
            array('id' => '4','category_id' => '4','admin_id' => '1','name' => 'Villa','slug' => 'villa','data' => '{"language":{"en":{"name":"Villa"},"es":{"name":"Villa"},"ar":{"name":"\\u0641\\u064a\\u0644\\u0627"},"hi":{"name":"\\u0935\\u093f\\u0932\\u093e"},"fr":{"name":"Villa"}}}','status' => '1','created_at' => '2025-01-24 11:30:49','updated_at' => '2025-03-27 13:36:38'),
            array('id' => '5','category_id' => '2','admin_id' => '1','name' => 'Bakery Café','slug' => 'bakery-cafe','data' => '{"language":{"en":{"name":"Bakery Caf\\u00e9"},"es":{"name":"Caf\\u00e9 Panader\\u00eda"},"ar":{"name":"\\u0645\\u0642\\u0647\\u0649 \\u0645\\u062e\\u0628\\u0632"},"hi":{"name":"\\u092c\\u0947\\u0915\\u0930\\u0940 \\u0915\\u0948\\u092b\\u0947"},"fr":{"name":"Caf\\u00e9-Boulangerie"}}}','status' => '1','created_at' => '2025-03-27 13:31:46','updated_at' => '2025-03-27 13:36:07'),
            array('id' => '6','category_id' => '3','admin_id' => '1','name' => 'Warehouse','slug' => 'warehouse','data' => '{"language":{"en":{"name":"Warehouse"},"es":{"name":"Almac\\u00e9n"},"ar":{"name":"\\u0645\\u0633\\u062a\\u0648\\u062f\\u0639"},"hi":{"name":"\\u0917\\u094b\\u0926\\u093e\\u092e"},"fr":{"name":"Entrep\\u00f4t"}}}','status' => '1','created_at' => '2025-03-27 13:32:16','updated_at' => '2025-03-27 13:35:35'),
            array('id' => '7','category_id' => '1','admin_id' => '1','name' => 'Duplex','slug' => 'duplex','data' => '{"language":{"en":{"name":"Duplex"},"es":{"name":"D\\u00faplex"},"ar":{"name":"\\u062f\\u0648\\u0628\\u0644\\u0643\\u0633"},"hi":{"name":"\\u0921\\u0941\\u092a\\u094d\\u0932\\u0947\\u0915\\u094d\\u0938"},"fr":{"name":"Duplex"}}}','status' => '1','created_at' => '2025-03-27 13:32:56','updated_at' => '2025-03-27 13:35:08')
          );
  
  

        SubCategory::insert($sub_categories);
    }
}
