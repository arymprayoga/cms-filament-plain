<?php

namespace App\Filament\Admin\Resources\HowToGuides\Pages;

use App\Filament\Admin\Resources\HowToGuides\HowToGuideResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHowToGuide extends EditRecord
{
    protected static string $resource = HowToGuideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
