<?php

namespace App\Filament\Admin\Resources\Tutorials\Pages;

use App\Filament\Admin\Resources\Tutorials\TutorialResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTutorial extends EditRecord
{
    protected static string $resource = TutorialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
