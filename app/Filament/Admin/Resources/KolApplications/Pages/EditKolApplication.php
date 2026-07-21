<?php

namespace App\Filament\Admin\Resources\KolApplications\Pages;

use App\Filament\Admin\Resources\KolApplications\KolApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKolApplication extends EditRecord
{
    protected static string $resource = KolApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
