<?php

namespace Tests\Feature;

use Database\Seeders\ComponentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComponentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ComponentSeeder::class);
    }

    public function test_component_catalog_displays_all_eight_entries(): void
    {
        $response = $this->get(route('components.index'));

        $response->assertOk()
            ->assertSee('Central Processing Unit (CPU)')
            ->assertSee('Graphics Processing Unit (GPU)')
            ->assertSee('Random Access Memory (RAM)')
            ->assertSee('Motherboard')
            ->assertSee('Storage (SSD / HDD)')
            ->assertSee('Power Supply Unit (PSU)')
            ->assertSee('Cooling System')
            ->assertSee('PC Case');
    }

    public function test_component_detail_displays_bilingual_content_and_specifications(): void
    {
        $response = $this->get(route('components.show', 1));

        $response->assertOk()
            ->assertSee('Central Processing Unit (CPU)')
            ->assertSee('Core count')
            ->assertSee('العربية')
            ->assertSee('وحدة المعالجة المركزية');
    }

    public function test_unknown_component_returns_a_not_found_response(): void
    {
        $this->get('/components/999999')->assertNotFound();
    }

    public function test_about_page_returns_a_successful_response(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Curiosity')
            ->assertSee('engineered.');
    }
}
