<?php

namespace Database\Seeders;

use App\Models\Projects;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectData = [
            [
                'title' => 'Kamaryut',
                'photo' => '/assets/img/projects/high-rise/kaMarYut.jpg',
                'sub_category_id' => 1,
            ],
            [
                'title' => 'Pyae Sone Chan Thar',
                'photo' => '/assets/img/projects/high-rise/pyaeSoneChanThar.jpg',
                'sub_category_id' => 1,
            ],
            [
                'title' => 'Han Thar Waddy Housing',
                'photo' => '/assets/img/projects/high-rise/hanTharWaddyHousing.jpg',
                'sub_category_id' => 1,
            ],
            [
                'title' => 'Pyae Sone Chan Thar',
                'photo' => '/assets/img/projects/high-rise/pyaeSoneChanThar2.jpg',
                'sub_category_id' => 1,
            ],
            [
                'title' => 'East University',
                'photo' => '/assets/img/projects/education/eastUniversity.jpg',
                'sub_category_id' => 2,
            ],
            [
                'title' => 'Myanmar Kids',
                'photo' => '/assets/img/projects/education/myanmar-kids.jpg',
                'sub_category_id' => 2,
            ],
            [
                'title' => 'BPI',
                'photo' => '/assets/img/projects/factory/BPI.jpg',
                'sub_category_id' => 3,
            ],
            [
                'title' => 'ThanLyin SEZ',
                'photo' => '/assets/img/projects/factory/thanlynSE.jpg',
                'sub_category_id' => 3,
            ],
            [
                'title' => 'Hlaing TharYar',
                'photo' => '/assets/img/projects/factory/HlaingTharYar.jpg',
                'sub_category_id' => 3,
            ],
            [
                'title' => 'TharKayTa City Mall',
                'photo' => '/assets/img/projects/goverment/tharKayTha.jpg',
                'sub_category_id' => 4,
            ],
            [
                'title' => 'NayPyiTaw Housing',
                'photo' => '/assets/img/projects/goverment/nayPyiTaw.jpg',
                'sub_category_id' => 4,
            ],
            [
                'title' => 'Showroom',
                'photo' => '/assets/img/projects/showroom/samsung.jpg',
                'sub_category_id' => 5,
            ],
            [
                'title' => 'Padomar Hotel',
                'photo' => '/assets/img/projects/hotel/pandoma.jpg',
                'sub_category_id' => 6,
            ],
            [
                'title' => 'Chan Myar Yeik Thar (Aung Ban)',
                'photo' => '/assets/img/projects/religion/chanMyaeYikeThar(aung ban).jpg',
                'sub_category_id' => 7,
            ],
            [
                'title' => 'Chan Myar Yeik Thar (YGN)',
                'photo' => '/assets/img/projects/religion/chanMyaeYikeThar(YGN).jpg',
                'sub_category_id' => 7,
            ],
            [
                'title' => 'Hmaw Bi',
                'photo' => '/assets/img/projects/private/hmawBi.jpg',
                'sub_category_id' => 8,
            ],
            [
                'title' => 'Shwe Pyi Thar',
                'photo' => '/assets/img/projects/private/shwePyiThar.jpg',
                'sub_category_id' => 8,
            ],
            [
                'title' => 'East Dagon',
                'photo' => '/assets/img/projects/private/eastDagon.jpg',
                'sub_category_id' => 8,
            ],
            [
                'title' => 'South Dagon',
                'photo' => '/assets/img/projects/private/southDagon.jpg',
                'sub_category_id' => 8,
            ],
            [
                'title' => 'TharKayTa_01',
                'photo' => '/assets/img/projects/private/tharKayTha_01.jpg',
                'sub_category_id' => 8,
            ],
            [
                'title' => 'TharKayTa_02',
                'photo' => '/assets/img/projects/private/tharKayTha_02.jpg',
                'sub_category_id' => 8,
            ],
        ];

        foreach($projectData as $project){
            Projects::create([
                'title' => $project['title'],
                'photo' => $project['photo'],
                'sub_category_id' => $project['sub_category_id'],
            ]);
        }
    }
}
