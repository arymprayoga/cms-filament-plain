<?php

namespace App\Filament\Admin\Resources\EmailSettings\Pages;

use App\Filament\Admin\Resources\EmailSettings\EmailSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEmailSetting extends CreateRecord
{
    protected static string $resource = EmailSettingResource::class;
}
