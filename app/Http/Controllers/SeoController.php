<?php

namespace App\Http\Controllers;

use App\Services\PortfolioDataService;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function sitemap(): Response
    {
        $projects = $this->portfolioData->getPublishedProjects();

        $xml = view('seo.sitemap', [
            'projects' => $projects,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $settings = $this->portfolioData->getSettings();
        $allowIndex = $settings->robots_index ?? true;

        $lines = [
            'User-agent: *',
            $allowIndex ? 'Allow: /' : 'Disallow: /',
            'Sitemap: '.route('seo.sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
