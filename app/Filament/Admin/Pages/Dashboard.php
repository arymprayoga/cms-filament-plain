<?php

namespace App\Filament\Admin\Pages;

use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('timeRange')
                    ->label('Time Range')
                    ->options([
                        7 => 'Last 7 days',
                        30 => 'Last 30 days',
                        90 => 'Last 90 days',
                    ])
                    ->default(30)
                    ->selectablePlaceholder(false)
                    ->native(false),
            ]);
    }
}
