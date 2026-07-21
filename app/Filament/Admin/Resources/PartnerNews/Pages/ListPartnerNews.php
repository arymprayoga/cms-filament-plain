<?php

namespace App\Filament\Admin\Resources\PartnerNews\Pages;

use App\Filament\Admin\Resources\PartnerNews\PartnerNewsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPartnerNews extends ListRecords
{
    protected static string $resource = PartnerNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
