<?php

namespace App\Support;

use App\Models\Property;

class SitemapBuilder
{
    public function xml(): string
    {
        $baseUrl = (string) config('site.url', 'https://springreallty.com');
        $now = now()->toIso8601String();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $staticPages = [
            '/' => ['lastmod' => $now, 'changefreq' => 'daily', 'priority' => '1.0'],
            '/about' => ['lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            '/contact' => ['lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            '/properties' => ['lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
        ];

        foreach ($staticPages as $path => $page) {
            $xml .= $this->url($baseUrl.$path, $page['lastmod'], $page['changefreq'], $page['priority']);
        }

        foreach (Property::query()->latest('updated_at')->get(['slug', 'updated_at']) as $property) {
            $xml .= $this->url(
                $baseUrl.'/properties/'.$property->slug,
                ($property->updated_at ?? now())->toIso8601String(),
                'weekly',
                '0.9',
            );
        }

        return $xml.'</urlset>';
    }

    private function url(string $location, string $lastmod, string $changefreq, string $priority): string
    {
        return '<url>'
            .'<loc>'.htmlspecialchars($location, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>'
            .'<lastmod>'.htmlspecialchars($lastmod, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</lastmod>'
            .'<changefreq>'.$changefreq.'</changefreq>'
            .'<priority>'.$priority.'</priority>'
            .'</url>';
    }
}
