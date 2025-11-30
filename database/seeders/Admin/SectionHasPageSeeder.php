<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\SetupPageHasSection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SectionHasPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $setup_page_has_sections = array(
          array('id' => '1','setup_page_id' => '1','site_section_id' => '4','position' => '1','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:03:29'),
          array('id' => '2','setup_page_id' => '1','site_section_id' => '5','position' => '2','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '3','setup_page_id' => '1','site_section_id' => '6','position' => '3','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '4','setup_page_id' => '1','site_section_id' => '7','position' => '4','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '5','setup_page_id' => '1','site_section_id' => '9','position' => '6','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '6','setup_page_id' => '1','site_section_id' => '10','position' => '7','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 11:08:35'),
          array('id' => '7','setup_page_id' => '1','site_section_id' => '11','position' => '5','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '8','setup_page_id' => '1','site_section_id' => '13','position' => '8','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '9','setup_page_id' => '1','site_section_id' => '17','position' => '9','status' => '1','created_at' => '2025-09-11 10:03:29','updated_at' => '2025-09-11 10:58:32'),
          array('id' => '10','setup_page_id' => '3','site_section_id' => '4','position' => '1','status' => '1','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:11:47'),
          array('id' => '11','setup_page_id' => '3','site_section_id' => '5','position' => '2','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '12','setup_page_id' => '3','site_section_id' => '6','position' => '3','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '13','setup_page_id' => '3','site_section_id' => '7','position' => '4','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '14','setup_page_id' => '3','site_section_id' => '9','position' => '5','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '15','setup_page_id' => '3','site_section_id' => '10','position' => '6','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '16','setup_page_id' => '3','site_section_id' => '11','position' => '7','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '17','setup_page_id' => '3','site_section_id' => '13','position' => '8','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '18','setup_page_id' => '3','site_section_id' => '17','position' => '9','status' => '0','created_at' => '2025-09-11 11:11:47','updated_at' => '2025-09-11 11:12:22'),
          array('id' => '19','setup_page_id' => '5','site_section_id' => '4','position' => '1','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '20','setup_page_id' => '5','site_section_id' => '5','position' => '2','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '21','setup_page_id' => '5','site_section_id' => '6','position' => '3','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '22','setup_page_id' => '5','site_section_id' => '7','position' => '4','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '23','setup_page_id' => '5','site_section_id' => '9','position' => '5','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '24','setup_page_id' => '5','site_section_id' => '10','position' => '6','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '25','setup_page_id' => '5','site_section_id' => '11','position' => '7','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '26','setup_page_id' => '5','site_section_id' => '13','position' => '8','status' => '0','created_at' => '2025-09-11 11:17:45','updated_at' => '2025-09-11 11:18:13'),
          array('id' => '27','setup_page_id' => '6','site_section_id' => '4','position' => '1','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15'),
          array('id' => '28','setup_page_id' => '6','site_section_id' => '5','position' => '2','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15'),
          array('id' => '29','setup_page_id' => '6','site_section_id' => '6','position' => '3','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15'),
          array('id' => '30','setup_page_id' => '6','site_section_id' => '7','position' => '4','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15'),
          array('id' => '31','setup_page_id' => '6','site_section_id' => '9','position' => '5','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15'),
          array('id' => '32','setup_page_id' => '6','site_section_id' => '10','position' => '6','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15'),
          array('id' => '33','setup_page_id' => '6','site_section_id' => '11','position' => '7','status' => '0','created_at' => '2025-09-11 11:28:47','updated_at' => '2025-09-11 11:31:15')
        );

        SetupPageHasSection::insert($setup_page_has_sections);
    }
}
