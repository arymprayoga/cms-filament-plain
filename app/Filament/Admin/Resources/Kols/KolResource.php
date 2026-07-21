<?php

namespace App\Filament\Admin\Resources\Kols;

use App\Filament\Admin\Resources\Kols\Pages\CreateKol;
use App\Filament\Admin\Resources\Kols\Pages\EditKol;
use App\Filament\Admin\Resources\Kols\Pages\ListKols;
use App\Filament\Admin\Resources\Kols\Schemas\KolForm;
use App\Filament\Admin\Resources\Kols\Tables\KolsTable;
use App\Models\Domain;
use App\Models\Kol;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KolResource extends Resource
{
    protected static ?string $model = Kol::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $navigationLabel = 'KOLs';

    protected static ?string $modelLabel = 'KOL';

    protected static ?string $pluralModelLabel = 'KOLs';

    public static function form(Schema $schema): Schema
    {
        return KolForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KolsTable::configure($table);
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
            'index' => ListKols::route('/'),
            'create' => CreateKol::route('/create'),
            'edit' => EditKol::route('/{record}/edit'),
        ];
    }
}
