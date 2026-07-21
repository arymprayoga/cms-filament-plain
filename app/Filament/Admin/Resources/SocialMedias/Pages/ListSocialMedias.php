<?php

namespace App\Filament\Admin\Resources\SocialMedias\Pages;

use App\Filament\Admin\Resources\SocialMedias\SocialMediaResource;
use App\Models\SocialMedia;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSocialMedias extends ListRecords
{
    protected static string $resource = SocialMediaResource::class;

    protected function getHeaderActions(): array
    {
        if (SocialMedia::count() >= 1) {
            return [];
        }

        return [
            CreateAction::make(),
        ];
    }
}
