<?php

namespace App\Filament\Admin\Resources\HowToGuides\Pages;

use App\Filament\Admin\Resources\HowToGuides\HowToGuideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHowToGuides extends ListRecords
{
    protected static string $resource = HowToGuideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
