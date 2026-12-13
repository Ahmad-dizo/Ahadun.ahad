<?php

// Faili hii huhifadhi orodha ya miradi, vipindi na maneno ya utepe wa ukurasa wa mwanzo.

namespace App\Data;

final class HomeData
{
    /**
     * @return array{
     *     ribbonItems: list<string>,
     *     projects: list<array{nameKey: string, descriptionKey: string, tagKey: string, href: string}>,
     *     episodes: list<array{nameKey: string, metaKey: string}>,
     *     articles: list<array{dateKey: string, titleKey: string}>
     * }
     */
    public static function forHomePage(): array
    {
        return [
            'ribbonItems' => [
                'ribbon_education',
                'ribbon_faith',
                'ribbon_inspiration',
                'ribbon_history',
                'ribbon_quran_sunnah',
                'ribbon_ladha',
            ],
            'projects' => [
                [
                    'nameKey' => 'p1_name',
                    'descriptionKey' => 'p1_desc',
                    'tagKey' => 'p1_tag',
                    'href' => '#',
                ],
                [
                    'nameKey' => 'p2_name',
                    'descriptionKey' => 'p2_desc',
                    'tagKey' => 'p2_tag',
                    'href' => '#podcast',
                ],
                [
                    'nameKey' => 'p3_name',
                    'descriptionKey' => 'p3_desc',
                    'tagKey' => 'p3_tag',
                    'href' => 'https://ahadunahadstudio.substack.com',
                ],
            ],
            'episodes' => [],
            'articles' => [],
        ];
    }
}
