<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $paths = [
            route('home', [], false),
            route('about', [], false),
            route('contact', [], false),
        ];

        foreach (config('safemax.services') as $service) {
            $paths[] = route('services.show', $service[0], false);
        }

        foreach (array_keys(config('safemax.projects')) as $slug) {
            $paths[] = route('projects.show', $slug, false);
        }

        $base = rtrim(config('app.url'), '/');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($paths as $path) {
            $xml .= '<url><loc>'.htmlspecialchars($base.$path, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc></url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
