<?php

namespace App\Filament\Admin\Resources\SocialMedias\Pages;

use App\Filament\Admin\Resources\SocialMedias\SocialMediaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSocialMedium extends EditRecord
{
    protected static string $resource = SocialMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
