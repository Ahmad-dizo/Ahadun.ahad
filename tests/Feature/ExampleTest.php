<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Jaribio hili linathibitisha kuwa ukurasa wa mwanzo unafunguka.
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    // Jaribio hili linathibitisha kuwa route huhifadhi lugha iliyochaguliwa.
    public function test_language_choice_is_saved_and_used_on_the_next_request(): void
    {
        $this->from('/')->get('/lang/en')->assertRedirect('/');

        $this->get('/')
            ->assertSee('<html lang="en">', false)
            ->assertSee('Projects');
    }

    // Jaribio hili linakataa lugha ambazo tovuti haitumii.
    public function test_language_route_rejects_unsupported_locales(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }
}
