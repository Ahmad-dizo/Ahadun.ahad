<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guest_is_redirected_away_from_project_management(): void
    {
        $this->get(route('admin.projects.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_a_bilingual_project(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), $this->projectData())
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('status', __('admin.project_created'));

        $this->assertDatabaseHas('projects', [
            'slug' => 'recap-series',
            'title_sw' => 'Recap Series',
            'title_en' => 'Recap Series',
            'is_published' => true,
        ]);
    }

    public function test_non_admin_cannot_create_a_project(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.projects.store'), $this->projectData())
            ->assertForbidden();

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_slug_must_be_unique(): void
    {
        Project::factory()->create(['slug' => 'recap-series']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), $this->projectData())
            ->assertSessionHasErrors('slug');
    }

    /**
     * @return array<string, bool|string>
     */
    private function projectData(): array
    {
        return [
            'title_sw' => 'Recap Series',
            'title_en' => 'Recap Series',
            'slug' => 'recap-series',
            'description_sw' => 'Muhtasari wa mihadhara ya Kiislamu kwa Kiswahili.',
            'description_en' => 'Summaries of Islamic lectures in Kiswahili.',
            'is_published' => true,
        ];
    }
}
