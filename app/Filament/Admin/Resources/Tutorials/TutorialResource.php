<?php

namespace App\Filament\Admin\Resources\Tutorials;

use App\Filament\Admin\Resources\Tutorials\Pages\CreateTutorial;
use App\Filament\Admin\Resources\Tutorials\Pages\EditTutorial;
use App\Filament\Admin\Resources\Tutorials\Pages\ListTutorials;
use App\Filament\Admin\Resources\Tutorials\Schemas\TutorialForm;
use App\Filament\Admin\Resources\Tutorials\Tables\TutorialsTable;
use App\Models\Domain;
use App\Models\Tutorial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TutorialResource extends Resource
{
    protected static ?string $model = Tutorial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlayCircle;

    protected static ?string $navigationLabel = 'Tutorials';

    protected static ?string $modelLabel = 'Tutorial';

    protected static ?string $pluralModelLabel = 'Tutorials';

    public static function form(Schema $schema): Schema
    {
        return TutorialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TutorialsTable::configure($table);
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
            'index' => ListTutorials::route('/'),
            'create' => CreateTutorial::route('/create'),
            'edit' => EditTutorial::route('/{record}/edit'),
        ];
    }
}
