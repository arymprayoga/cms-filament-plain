<?php

namespace App\Filament\Admin\Resources\EmailSettings\Pages;

use App\Filament\Admin\Resources\EmailSettings\EmailSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEmailSetting extends EditRecord
{
    protected static string $resource = EmailSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
