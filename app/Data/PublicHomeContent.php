<?php

namespace App\Data;

use App\Models\Project;
use App\Models\ProjectItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class PublicHomeContent
{
    /**
     * @return array{
     *     episodes: Collection<int, array{title: string, description: ?string, audio_url: string}>,
     *     articles: Collection<int, array{date: string, title: string, description: ?string, href: string, external: bool}>
     * }
     */
    public static function forHomePage(): array
    {
        return [
            'episodes' => self::episodes(),
            'articles' => self::articles(3),
        ];
    }

    /**
     * @return Collection<int, array{date: string, title: string, description: ?string, href: string, external: bool}>
     */
    public static function articles(?int $limit = null): Collection
    {
        $project = Project::query()
            ->where('slug', 'makala-za-kiswahili')
            ->where('is_published', true)
            ->first();

        if (! $project instanceof Project) {
            return collect();
        }

        return $project->items()
            ->where('is_published', true)
            ->where(function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('type', 'article')
                        ->whereNotNull('body_sw')
                        ->whereNotNull('body_en');
                })->orWhere(function (Builder $query): void {
                    $query->where('type', 'link')
                        ->whereNotNull('external_url');
                });
            })
            ->when($limit !== null, fn ($query) => $query->limit($limit))
            ->get()
            ->map(function (ProjectItem $item) use ($project): array {
                $isExternal = $item->type === 'link';

                return [
                    'date' => $item->created_at->format('d/m/Y'),
                    'title' => app()->getLocale() === 'sw' ? $item->title_sw : $item->title_en,
                    'description' => app()->getLocale() === 'sw' ? $item->description_sw : $item->description_en,
                    'href' => $isExternal
                        ? $item->external_url
                        : route('projects.show', $project->slug).'#project-item-'.$item->id,
                    'external' => $isExternal,
                ];
            })
            ->values();
    }

    /**
     * @return Collection<int, array{title: string, description: ?string, audio_url: string}>
     */
    private static function episodes(): Collection
    {
        $project = Project::query()
            ->where('slug', 'ladha-ya-imaan')
            ->where('is_published', true)
            ->first();

        if (! $project instanceof Project) {
            return collect();
        }

        return $project->items()
            ->where('is_published', true)
            ->where('type', 'audio')
            ->whereNotNull('media_path')
            ->limit(3)
            ->get()
            ->map(fn (ProjectItem $item): array => [
                'title' => app()->getLocale() === 'sw' ? $item->title_sw : $item->title_en,
                'description' => app()->getLocale() === 'sw' ? $item->description_sw : $item->description_en,
                'audio_url' => asset('storage/'.$item->media_path),
            ])
            ->values();
    }
}
