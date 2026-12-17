<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'recap-series',
                'title_sw' => 'Recap Series',
                'title_en' => 'Recap Series',
                'description_sw' => 'Infographics za Kiswahili zinazotafsiri na kufupisha mihadhara ya kimataifa Tanzania, zikiwemo Reforming Generations 2023 na 2024: Sealing the Cracks.',
                'description_en' => 'Kiswahili infographics translating and summarizing international lectures in Tanzania, including Reforming Generations 2023 and 2024: Sealing the Cracks.',
                'is_published' => false,
            ],
            [
                'slug' => 'ladha-ya-imaan',
                'title_sw' => 'Ladha ya Imaan',
                'title_en' => 'Ladha ya Imaan',
                'description_sw' => 'Podcast ya Kiswahili kuhusu imani, maisha na maana ya kuwa Muislamu.',
                'description_en' => 'A Kiswahili podcast about faith, life and what it means to be a Muslim.',
                'is_published' => false,
            ],
            [
                'slug' => 'makala-za-kiswahili',
                'title_sw' => 'Makala za Kiswahili',
                'title_en' => 'Swahili Articles',
                'description_sw' => 'Makala za kusoma kwa utulivu zinazochapishwa kwenye Substack ya Ahadun Ahad.',
                'description_en' => 'Articles to read at your own pace, published on the Ahadun Ahad Substack.',
                'is_published' => false,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->firstOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
