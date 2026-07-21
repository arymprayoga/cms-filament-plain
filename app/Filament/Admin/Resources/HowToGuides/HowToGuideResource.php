<?php

namespace App\Filament\Admin\Resources\HowToGuides;

use App\Filament\Admin\Resources\HowToGuides\Pages\CreateHowToGuide;
use App\Filament\Admin\Resources\HowToGuides\Pages\EditHowToGuide;
use App\Filament\Admin\Resources\HowToGuides\Pages\ListHowToGuides;
use App\Filament\Admin\Resources\HowToGuides\Schemas\HowToGuideForm;
use App\Filament\Admin\Resources\HowToGuides\Tables\HowToGuidesTable;
use App\Models\Domain;
use App\Models\HowToGuide;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HowToGuideResource extends Resource
{
    protected static ?string $model = HowToGuide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'How-to Guides';

    protected static ?string $modelLabel = 'How-to Guide';

    protected static ?string $pluralModelLabel = 'How-to Guides';

    public static function form(Schema $schema): Schema
    {
        return HowToGuideForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HowToGuidesTable::configure($table);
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
            'index' => ListHowToGuides::route('/'),
            'create' => CreateHowToGuide::route('/create'),
            'edit' => EditHowToGuide::route('/{record}/edit'),
        ];
    }
}
