<?php

namespace App\Filament\Admin\Resources\EmailSettings\Pages;

use App\Filament\Admin\Resources\EmailSettings\EmailSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmailSettings extends ListRecords
{
    protected static string $resource = EmailSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
