<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use App\Models\Admin\SocialShare as SocialShareModel;
 use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SocialShareSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $socialShare = [
            [
                'name' => 'Facebook',
                'slug' => Str::slug('Facebook'),
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Whatsapp',
                'slug' => Str::slug('Whatsapp'),
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'LinkedIn',
                'slug' => Str::slug('LinkedIn'),
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Twitter',
                'slug' => Str::slug('Twitter'),
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        SocialShareModel::insert($socialShare);


    }
}
