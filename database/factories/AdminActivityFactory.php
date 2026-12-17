<?php

namespace Database\Factories;

use App\Models\AdminActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdminActivity>
 */
class AdminActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'actor_id' => User::factory()->admin(),
            'actor_name' => fake()->name(),
            'actor_email' => fake()->safeEmail(),
            'event' => 'project_created',
            'subject_type' => 'Project',
            'subject_id' => fake()->numberBetween(1, 100),
            'subject_label' => fake()->sentence(3),
            'changed_fields' => ['title_sw', 'slug'],
        ];
    }
}
