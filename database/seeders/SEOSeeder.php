<?php

namespace Database\Seeders;

use App\Models\SEO;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SEOSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SEO::create([
            'title' => 'THAYA Engineering Co.,Ltd',
            'description' => 'Thaya Engineering Co., Ltd. is mainly provides Aluminium Products. It is located at 308, Thudhamar St., (Nga) Ward, North Okkalapa.',
            'keywords' => 'THAYA Engineering Co.,Ltd',
            'social_title' => 'THAYA Engineering Co.,Ltd',
            'social_description' => 'Thaya Engineering Co., Ltd. is mainly provides Aluminium Products. It is located at 308, Thudhamar St., (Nga) Ward, North Okkalapa.',
            'image' => '',
        ]);
    }
}

