<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name_en' => 'Indoor Plants',
                'name_ta' => 'உள்ளரங்க செடிகள்'
            ],
            [
                'name_en' => 'Outdoor Plants',
                'name_ta' => 'வெளிப்புற செடிகள்'
            ],
            [
                'name_en' => 'Succulents',
                'name_ta' => 'சக்குலென்ட்ஸ்'
            ],
            [
                'name_en' => 'Flowering Plants',
                'name_ta' => 'மலர் செடிகள்'
            ]
        ]);
    }
}
