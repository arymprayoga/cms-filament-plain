<?php

namespace App\Filament\Admin\Resources\Tutorials\Pages;

use App\Filament\Admin\Resources\Tutorials\TutorialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTutorial extends CreateRecord
{
    protected static string $resource = TutorialResource::class;
}
