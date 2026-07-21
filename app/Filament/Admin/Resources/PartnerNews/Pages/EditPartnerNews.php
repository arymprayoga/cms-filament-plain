<?php

namespace App\Filament\Admin\Resources\PartnerNews\Pages;

use App\Filament\Admin\Resources\PartnerNews\PartnerNewsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPartnerNews extends EditRecord
{
    protected static string $resource = PartnerNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
