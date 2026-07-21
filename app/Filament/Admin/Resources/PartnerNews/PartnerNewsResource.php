<?php

namespace App\Filament\Admin\Resources\PartnerNews;

use App\Filament\Admin\Resources\PartnerNews\Pages\CreatePartnerNews;
use App\Filament\Admin\Resources\PartnerNews\Pages\EditPartnerNews;
use App\Filament\Admin\Resources\PartnerNews\Pages\ListPartnerNews;
use App\Filament\Admin\Resources\PartnerNews\Schemas\PartnerNewsForm;
use App\Filament\Admin\Resources\PartnerNews\Tables\PartnerNewsTable;
use App\Models\Domain;
use App\Models\PartnerNews;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PartnerNewsResource extends Resource
{
    protected static ?string $model = PartnerNews::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $navigationLabel = 'Partner News';

    protected static ?string $modelLabel = 'Partner News';

    protected static ?string $pluralModelLabel = 'Partner News';

    public static function form(Schema $schema): Schema
    {
        return PartnerNewsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PartnerNewsTable::configure($table);
    }

    public static function getTenantModel(): ?string
    {
        return Domain::class;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartnerNews::route('/'),
            'create' => CreatePartnerNews::route('/create'),
            'edit' => EditPartnerNews::route('/{record}/edit'),
        ];
    }
}
