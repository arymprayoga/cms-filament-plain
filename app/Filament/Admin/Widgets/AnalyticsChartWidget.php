<?php

namespace App\Filament\Admin\Widgets;

use App\Services\GoogleAnalyticsService;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class AnalyticsChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Pageviews';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $domainSlug = filament()->getTenant()?->slug ?? 'global';
        $days = (int) ($this->pageFilters['timeRange'] ?? 30);
        $service = app(GoogleAnalyticsService::class);
        $chartData = $service->getPageviewsChartData($domainSlug, $days);

        return [
            'datasets' => [
                [
                    'label' => 'Pageviews',
                    'data' => $chartData['data'],
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $chartData['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
