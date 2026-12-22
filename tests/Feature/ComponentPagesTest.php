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

    public function test_component_detail_displays_english_content_and_specifications(): void
    {
        $response = $this->get(route('components.show', 1));

        $response->assertOk()
            ->assertSee('Central Processing Unit (CPU)')
            ->assertSee('Core count')
            ->assertSee('How it works')
            ->assertSee('The Central Processing Unit (CPU)')
            ->assertDontSee('وحدة المعالجة المركزية هي المسؤولة');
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

    public function test_arabic_homepage_uses_rtl_and_translated_interface(): void
    {
        $this->withCookie('itm_locale', 'ar')
            ->get(route('home'))
            ->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)
            ->assertSee('تعرّف على مكونات الحاسوب')
            ->assertSee('استكشف المكونات')
            ->assertSee('وحدة المعالجة المركزية (CPU)');
    }

    public function test_arabic_catalog_translates_all_component_titles_and_categories(): void
    {
        $this->withCookie('itm_locale', 'ar')
            ->get(route('components.index'))
            ->assertOk()
            ->assertSee('وحدة المعالجة المركزية (CPU)')
            ->assertSee('وحدة معالجة الرسوميات (GPU)')
            ->assertSee('ذاكرة الوصول العشوائي (RAM)')
            ->assertSee('اللوحة الأم')
            ->assertSee('وحدات التخزين (SSD / HDD)')
            ->assertSee('وحدة تزويد الطاقة (PSU)')
            ->assertSee('نظام التبريد')
            ->assertSee('هيكل الحاسوب')
            ->assertSee('الرسوميات')
            ->assertSee('التخزين');
    }

    public function test_arabic_component_detail_translates_content_and_specifications(): void
    {
        $this->withCookie('itm_locale', 'ar')
            ->get(route('components.show', 1))
            ->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)
            ->assertSee('وحدة المعالجة المركزية (CPU)')
            ->assertSee('كيف يعمل')
            ->assertSee('عدد الأنوية')
            ->assertSee('تنفيذ التعليمات وتنسيق عمليات النظام')
            ->assertSee('وحدة المعالجة المركزية هي المسؤولة عن تنفيذ تعليمات البرامج')
            ->assertDontSee('How it works');
    }

    public function test_arabic_about_page_uses_localized_project_copy(): void
    {
        $this->withCookie('itm_locale', 'ar')
            ->get(route('about'))
            ->assertOk()
            ->assertSee('عن هذا الدليل')
            ->assertSee('الحاسوب حوارٌ بين مكوناته.')
            ->assertSee('اشرح الوظيفة.');
    }

    public function test_arabic_specification_labels_are_available_for_all_eight_components(): void
    {
        $expectedLabels = [
            1 => 'عدد الأنوية',
            2 => 'ذاكرة الرسوميات',
            3 => 'معدل نقل البيانات',
            4 => 'مقبس المعالج',
            5 => 'واجهة الاتصال',
            6 => 'القدرة الاسمية',
            7 => 'الأداء الحراري',
            8 => 'المساحة المتاحة للبطاقة الرسومية',
        ];

        foreach ($expectedLabels as $componentId => $label) {
            $this->withCookie('itm_locale', 'ar')
                ->get(route('components.show', $componentId))
                ->assertOk()
                ->assertSee($label);
        }
    }

    public function test_language_switch_sets_a_one_year_preference_cookie_and_returns_to_current_page(): void
    {
        $this->post(route('language.update'), [
            'locale' => 'ar',
            'return_to' => '/components',
        ])
            ->assertRedirect('/components')
            ->assertCookie('itm_locale', 'ar');
    }

    public function test_language_switch_rejects_external_return_destinations(): void
    {
        $this->post(route('language.update'), [
            'locale' => 'en',
            'return_to' => 'https://example.com',
        ])->assertRedirect('/');
    }
}
