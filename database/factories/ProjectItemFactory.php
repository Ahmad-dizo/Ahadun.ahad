<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectItem>
 */
class ProjectItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'type' => 'article',
            'title_sw' => fake()->sentence(3),
            'title_en' => fake()->sentence(3),
            'description_sw' => fake()->sentence(),
            'description_en' => fake()->sentence(),
            'body_sw' => fake()->paragraphs(2, true),
            'body_en' => fake()->paragraphs(2, true),
            'media_path' => null,
            'media_mime' => null,
            'external_url' => null,
            'sort_order' => fake()->numberBetween(0, 20),
            'is_published' => false,
        ];
    }
}
