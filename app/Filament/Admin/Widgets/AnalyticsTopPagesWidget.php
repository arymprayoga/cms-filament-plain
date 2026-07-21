<?php

namespace App\Filament\Admin\Widgets;

use App\Services\GoogleAnalyticsService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Collection;

class AnalyticsTopPagesWidget extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Top Pages';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $domainSlug = filament()->getTenant()?->slug ?? 'global';
        $days = (int) ($this->pageFilters['timeRange'] ?? 30);
        $service = app(GoogleAnalyticsService::class);
        $pages = $service->getTopPages($domainSlug, $days);

        $records = collect($pages)
            ->map(fn (array $page, int $index): array => array_merge($page, ['id' => $index]));

        return $table
            ->records(fn (): Collection => $records)
            ->columns([
                TextColumn::make('path')
                    ->label('Page Path')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('views')
                    ->label('Views')
                    ->numeric()
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
