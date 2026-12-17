<?php

namespace App\Data;

use App\Models\Project;
use Illuminate\Support\Collection;

final class PublicProjectListing
{
    /**
     * @return Collection<int, array{title: string, description: string, tag: string, href: string, image: ?string}>
     */
    public static function make(): Collection
    {
        return Project::query()
            ->where('is_published', true)
            ->latest()
            ->get()
            ->map(fn (Project $project): array => [
                'slug' => $project->slug,
                'title' => app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en,
                'description' => app()->getLocale() === 'sw' ? $project->description_sw : $project->description_en,
                'tag' => __('projects.project_tag'),
                'href' => route('projects.show', $project->slug),
                'image' => $project->cover_image ? asset('storage/'.$project->cover_image) : null,
            ])
            ->values();
    }
}
