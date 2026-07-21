<?php

namespace App\Filament\Admin\Widgets;

use App\Services\GoogleAnalyticsService;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsStatsWidget extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $domainSlug = filament()->getTenant()?->slug ?? 'global';
        $days = (int) ($this->pageFilters['timeRange'] ?? 30);
        $service = app(GoogleAnalyticsService::class);
        $stats = $service->getOverviewStats($domainSlug, $days);

        return [
            Stat::make('Pageviews', number_format($stats['pageviews']))
                ->description('Total page views')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('Unique Visitors', number_format($stats['visitors']))
                ->description('Unique visitors')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Sessions', number_format($stats['sessions']))
                ->description('Total sessions')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Bounce Rate', $stats['bounce_rate'].'%')
                ->description('Average bounce rate')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
        ];
    }
}
