<?php

namespace App\Filament\Admin\Resources\Kols\Pages;

use App\Filament\Admin\Resources\Kols\KolResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKols extends ListRecords
{
    protected static string $resource = KolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
