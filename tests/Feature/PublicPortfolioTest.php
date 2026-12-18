<?php

namespace Tests\Feature;

use App\Services\PortfolioDataService;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class PublicPortfolioTest extends TestCase
{
    public function test_homepage_renders_complete_portfolio_content_without_admin_links(): void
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
            ->assertSee('https://dev.to/nazmus_sakib_2036', false)
            ->assertDontSee('Admin Portal')
            ->assertDontSee('/admin/login');
    }

    public function test_admin_routes_are_removed(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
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

    public function test_project_detail_page_renders_published_and_hides_unpublished(): void
    {
        $this->get(route('projects.show', 'twin-campus'))
            ->assertOk()
            ->assertSee('Twin Campus')
            ->assertSee('https://github.com/NazmusSakib2036/Twin_Campus', false);

        $projects = config('portfolio.projects');
        $projects[] = [
            'title' => 'Internal Draft App',
            'slug' => 'internal-draft-app',
            'description' => 'Work in progress project.',
            'category' => 'Internal',
            'is_published' => false,
            'sort_order' => 99,
        ];
        Config::set('portfolio.projects', $projects);
        app(PortfolioDataService::class)->clearCache();

        $this->get(route('projects.show', 'internal-draft-app'))->assertNotFound();
        $this->get(route('projects.show', 'non-existent-slug'))->assertNotFound();
    }

    public function test_cv_download_serves_pdf_file(): void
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
            ->assertDontSee('Disallow: /admin')
            ->assertSee(route('seo.sitemap'), false);

        Config::set('portfolio.settings.robots_index', false);
        app(PortfolioDataService::class)->clearCache();

        $this->get(route('seo.robots'))
            ->assertOk()
            ->assertSee('Disallow: /');
    }
}
