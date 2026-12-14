<?php

namespace Tests\Feature;

use Database\Seeders\ComponentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_returns_a_successful_response(): void
    {
        $this->seed(ComponentSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('The anatomy of')
            ->assertSee('Central Processing Unit (CPU)');
    }
}
