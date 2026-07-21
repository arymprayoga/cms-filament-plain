<?php

namespace App\Filament\Admin\Resources\BusinessApplications\Pages;

use App\Filament\Admin\Resources\BusinessApplications\BusinessApplicationResource;
use Filament\Resources\Pages\ListRecords;

class ListBusinessApplication extends ListRecords
{
    protected static string $resource = BusinessApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
