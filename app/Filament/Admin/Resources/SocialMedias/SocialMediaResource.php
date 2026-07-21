<?php

namespace App\Filament\Admin\Resources\SocialMedias;

use App\Filament\Admin\Resources\SocialMedias\Pages\CreateSocialMedium;
use App\Filament\Admin\Resources\SocialMedias\Pages\EditSocialMedium;
use App\Filament\Admin\Resources\SocialMedias\Pages\ListSocialMedias;
use App\Filament\Admin\Resources\SocialMedias\Schemas\SocialMediaForm;
use App\Filament\Admin\Resources\SocialMedias\Tables\SocialMediasTable;
use App\Models\Domain;
use App\Models\SocialMedia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SocialMediaResource extends Resource
{
    protected static ?string $model = SocialMedia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $navigationLabel = 'Social Media';

    protected static ?string $modelLabel = 'Social Media';

    protected static ?string $pluralModelLabel = 'Social Media';

    public static function form(Schema $schema): Schema
    {
        return SocialMediaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SocialMediasTable::configure($table);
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
            'index' => ListSocialMedias::route('/'),
            'create' => CreateSocialMedium::route('/create'),
            'edit' => EditSocialMedium::route('/{record}/edit'),
        ];
    }
}
