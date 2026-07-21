<?php

namespace App\Filament\Admin\Resources\EmailSettings;

use App\Filament\Admin\Resources\EmailSettings\Pages\CreateEmailSetting;
use App\Filament\Admin\Resources\EmailSettings\Pages\EditEmailSetting;
use App\Filament\Admin\Resources\EmailSettings\Pages\ListEmailSettings;
use App\Filament\Admin\Resources\EmailSettings\Schemas\EmailSettingForm;
use App\Filament\Admin\Resources\EmailSettings\Tables\EmailSettingsTable;
use App\Models\Domain;
use App\Models\EmailSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EmailSettingResource extends Resource
{
    protected static ?string $model = EmailSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $navigationLabel = 'Email Settings';

    protected static ?string $modelLabel = 'Email Setting';

    protected static ?string $pluralModelLabel = 'Email Settings';

    public static function form(Schema $schema): Schema
    {
        return EmailSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmailSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getTenantModel(): ?string
    {
        return Domain::class;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmailSettings::route('/'),
            'create' => CreateEmailSetting::route('/create'),
            'edit' => EditEmailSetting::route('/{record}/edit'),
        ];
    }
}
