<?php

namespace App\Filament\Admin\Resources\KolApplications\Pages;

use App\Filament\Admin\Resources\KolApplications\KolApplicationResource;
use Filament\Resources\Pages\ListRecords;

class ListKolApplication extends ListRecords
{
    protected static string $resource = KolApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
