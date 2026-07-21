<?php

namespace App\Filament\Admin\Resources\Tutorials\Pages;

use App\Filament\Admin\Resources\Tutorials\TutorialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTutorials extends ListRecords
{
    protected static string $resource = TutorialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
