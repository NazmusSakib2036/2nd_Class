<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\WebsiteSetting;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(PortfolioSeeder::class);
    }

    public function test_homepage_renders_complete_portfolio_content(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Nazmus Sakib')
            ->assertSee('Full-Stack Web Developer | Laravel & Modern Web Technologies', false)
            ->assertSee('Twin Campus')
            ->assertSee('Padma TV')
            ->assertSee('Photo Hunt AI Vision')
            ->assertSee('WebShield')
            ->assertSee('Nature Fresh Agro Park')
            ->assertSee('Trusted Electronic BD')
            ->assertSee('Chief Technology Officer (CTO) | Full-Stack Developer')
            ->assertSee('Northern University Bangladesh')
            ->assertSee('3.50 / 4.00')
            ->assertSee('https://github.com/NazmusSakib2036', false)
            ->assertSee('https://dev.to/nazmus_sakib_2036', false);
    }

    public function test_projects_archive_supports_category_and_search_filtering(): void
    {
        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Twin Campus')
            ->assertSee('Photo Hunt AI Vision');

        $this->get(route('projects.index', ['category' => 'AI Application']))
            ->assertOk()
            ->assertSee('Photo Hunt AI Vision')
            ->assertDontSee('WebShield');

        $this->get(route('projects.index', ['q' => 'Security']))
            ->assertOk()
            ->assertSee('WebShield')
            ->assertDontSee('Radia Fashion');
    }

    public function test_project_detail_page_renders_published_and_hides_drafts(): void
    {
        $published = Project::query()->where('slug', 'twin-campus')->firstOrFail();

        $this->get(route('projects.show', $published))
            ->assertOk()
            ->assertSee('Twin Campus')
            ->assertSee('https://github.com/NazmusSakib2036/Twin_Campus', false);

        $draft = Project::query()->create([
            'title' => 'Internal Draft App',
            'slug' => 'internal-draft-app',
            'description' => 'Work in progress project.',
            'category' => 'Internal',
            'is_published' => false,
        ]);

        $this->get(route('projects.show', $draft))->assertNotFound();
    }

    public function test_cv_download_serves_seeded_pdf_file(): void
    {
        $response = $this->get(route('cv.download'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_sitemap_and_robots_endpoints_render_valid_seo_responses(): void
    {
        $this->get(route('seo.sitemap'))
            ->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8')
            ->assertSee(route('projects.show', 'twin-campus'), false);

        $this->get(route('seo.robots'))
            ->assertOk()
            ->assertSee('Allow: /')
            ->assertSee('Disallow: /admin')
            ->assertSee(route('seo.sitemap'), false);

        WebsiteSetting::query()->first()->update(['robots_index' => false]);
        cache()->flush();

        $this->get(route('seo.robots'))
            ->assertOk()
            ->assertSee('Disallow: /');
    }
}
