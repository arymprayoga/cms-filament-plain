<?php

namespace App\Services;

class GoogleAnalyticsService
{
    public function getOverviewStats(string $domainSlug, int $days): array
    {
        $multiplier = $domainSlug === 'global' ? 1.5 : 1.0;

        return [
            'pageviews' => round(12500 * $multiplier * ($days / 30)),
            'visitors' => round(4200 * $multiplier * ($days / 30)),
            'sessions' => round(6800 * $multiplier * ($days / 30)),
            'bounce_rate' => $domainSlug === 'global' ? 42.5 : 38.2,
        ];
    }

    public function getPageviewsChartData(string $domainSlug, int $days): array
    {
        $multiplier = $domainSlug === 'global' ? 1.5 : 1.0;
        $data = [];
        $labels = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M d');
            $data[] = round((300 + rand(-50, 50)) * $multiplier);
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    public function getTopPages(string $domainSlug, int $days): array
    {
        $pages = $domainSlug === 'global'
            ? [
                ['path' => '/', 'views' => 4520],
                ['path' => '/products', 'views' => 3210],
                ['path' => '/articles/featured', 'views' => 1890],
                ['path' => '/contact', 'views' => 1200],
                ['path' => '/about', 'views' => 980],
                ['path' => '/tutorials', 'views' => 850],
                ['path' => '/promotions', 'views' => 720],
                ['path' => '/kol', 'views' => 650],
                ['path' => '/articles/news', 'views' => 540],
                ['path' => '/how-to-guides', 'views' => 430],
            ]
            : [
                ['path' => '/', 'views' => 3013],
                ['path' => '/products', 'views' => 2140],
                ['path' => '/articles/featured', 'views' => 1260],
                ['path' => '/contact', 'views' => 800],
                ['path' => '/about', 'views' => 653],
                ['path' => '/tutorials', 'views' => 566],
                ['path' => '/promotions', 'views' => 480],
                ['path' => '/kol', 'views' => 433],
                ['path' => '/articles/news', 'views' => 360],
                ['path' => '/how-to-guides', 'views' => 286],
            ];

        return array_map(fn (array $page): array => [
            'path' => $page['path'],
            'views' => round($page['views'] * ($days / 30)),
        ], $pages);
    }

    public function getTrafficSources(string $domainSlug, int $days): array
    {
        $sources = $domainSlug === 'global'
            ? [
                ['source' => 'Organic Search', 'visitors' => 2100],
                ['source' => 'Direct', 'visitors' => 1800],
                ['source' => 'Social Media', 'visitors' => 950],
                ['source' => 'Referral', 'visitors' => 620],
                ['source' => 'Email', 'visitors' => 380],
            ]
            : [
                ['source' => 'Organic Search', 'visitors' => 1400],
                ['source' => 'Direct', 'visitors' => 1200],
                ['source' => 'Social Media', 'visitors' => 633],
                ['source' => 'Referral', 'visitors' => 413],
                ['source' => 'Email', 'visitors' => 253],
            ];

        return array_map(fn (array $source): array => [
            'source' => $source['source'],
            'visitors' => round($source['visitors'] * ($days / 30)),
        ], $sources);
    }
}
