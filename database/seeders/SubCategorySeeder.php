<?php

namespace Database\Seeders;

use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subCategories = [
            [
                'name' => 'High-Rise Building',
                'banner_img' => '/assets/img/projects/high-rise/high-rise-banner.jpg',
                'category_id' => 1,
            ],
            [
                'name' => 'Education',
                'banner_img' => '/assets/img/projects/education/education-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Factory',
                'banner_img' => '/assets/img/projects/factory/factory-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Government',
                'banner_img' => '/assets/img/projects/goverment/gov-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Showroom',
                'banner_img' => '/assets/img/projects/showroom/showroom-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Hotel',
                'banner_img' => '/assets/img/projects/hotel/hotel-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Religion',
                'banner_img' => '/assets/img/projects/religion/religion-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Private',
                'banner_img' => '/assets/img/projects/private/private-banner.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'Aluminium Window',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Aluminium Door',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Aluminium Curtain Wall',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Aluminium Trellis',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Frameless Tempered Door',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Sensor Door',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Glass Roofing(Skylight)',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Glass Handrail',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Shower Screen',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Composite Panel',
                'banner_img' => '',
                'category_id' => 2
            ],
            [
                'name' => 'Aluminium',
                'banner_img' => '',
                'category_id' => 3
            ],
            [
                'name' => 'Glass',
                'banner_img' => '',
                'category_id' => 3
            ],
        ];

        foreach($subCategories as $subCategory){
            SubCategory::create([
                'name' => $subCategory['name'],
                'banner_img' => $subCategory['banner_img'],
                'category_id' => $subCategory['category_id'],
            ]);
        }
    }
}
