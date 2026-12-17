<?php

// Faili hii huhifadhi maneno ya utepe wa ukurasa wa mwanzo.

namespace App\Data;

final class HomeData
{
    /**
     * @return array{
     *     ribbonItems: list<string>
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
        ];
    }
}
