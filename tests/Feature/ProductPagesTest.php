<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProjectSeeder::class);
    }

    public function test_product_page_shows_content_in_each_language(): void
    {
        $this->get('/products/pharos')->assertOk()
            ->assertSee('Travel &amp; tourism', false)
            ->assertSee('One booking inbox')
            ->assertSee('Laravel 13, PHP 8.3')
            ->assertSee('href="https://travel-agency.pyraven.com"', false);

        $this->get('/ar/products/pharos')->assertOk()
            ->assertSee('السفر والسياحة')
            ->assertSee('صندوق حجوزات واحد')
            ->assertSee('شاهد النسخة التجريبية');
    }

    public function test_gymivida_keeps_its_content_and_arabic_link(): void
    {
        $this->get('/products/gymivida')->assertOk()
            ->assertSee('Fitness discovery marketplace')
            ->assertSee('One platform for both sides of the gym.');

        $this->get('/products')->assertSee('class="mock-phone"', false);

        $this->get('/ar/products/gymivida')->assertOk()->assertSee('href="https://gymivida.com/ar"', false);
    }

    public function test_arabic_falls_back_to_english_when_empty(): void
    {
        Project::where('slug', 'pharos')->first()->update(['category' => ['en' => 'Travel', 'ar' => null]]);

        $this->get('/ar/products/pharos')->assertSee('Travel');
    }

    public function test_hidden_and_unknown_products_are_404(): void
    {
        Project::where('slug', 'pharos')->update(['is_active' => false]);

        $this->get('/products/pharos')->assertNotFound();
        $this->get('/products/nope')->assertNotFound();
        $this->get('/products')->assertDontSee('/products/pharos', false);
        $this->get('/sitemap.xml')->assertDontSee('/products/pharos', false);
    }

    public function test_home_lists_only_featured_products(): void
    {
        Project::where('slug', 'pharos')->update(['is_featured' => false]);

        $this->get('/')->assertSee('/products/gymivida', false)->assertDontSee('Ready-made website');
        $this->get('/products')->assertSee('Ready-made website');
    }

    public function test_contact_form_prefills_subject_from_product(): void
    {
        $this->get('/contact?product=pharos')->assertSee('value="Pharos inquiry"', false);
        $this->get('/ar/contact?product=pharos')->assertSee('value="استفسار عن Pharos"', false);
    }

    public function test_admin_can_open_project_forms(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'asemmohsen911@gmail.com']));

        $this->get('/admin/projects')->assertOk()->assertSee('Pharos');
        $this->get('/admin/projects/create')->assertOk()->assertSee('العربية');
        $this->get('/admin/projects/pharos/edit')->assertOk()->assertSee('Feature cards');
    }
}
