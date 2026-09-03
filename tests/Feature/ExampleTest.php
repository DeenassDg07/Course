<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Course::factory()->create(['title' => 'Видимый курс', 'is_published' => true]);
        Course::factory()->create(['title' => 'Скрытый курс', 'is_published' => false]);

        $response = $this->get('/');

        $response->assertOk()->assertSee('Видимый курс')->assertDontSee('Скрытый курс');
    }
}
