<?php

namespace App\Filament\Admin\Resources\KolApplications;

use App\Filament\Admin\Resources\KolApplications\Pages\ListKolApplication;
use App\Filament\Admin\Resources\KolApplications\Pages\ViewKolApplication;
use App\Filament\Admin\Resources\KolApplications\Schemas\KolApplicationForm;
use App\Filament\Admin\Resources\KolApplications\Tables\KolApplicationsTable;
use App\Models\Domain;
use App\Models\KolApplication;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KolApplicationResource extends Resource
{
    protected static ?string $model = KolApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'KOL Applications';

    protected static ?string $modelLabel = 'KOL Application';

    protected static ?string $pluralModelLabel = 'KOL Applications';

    public static function form(Schema $schema): Schema
    {
        return KolApplicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KolApplicationsTable::configure($table);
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

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->schema([
                        TextEntry::make('full_name'),
                        TextEntry::make('email'),
                        TextEntry::make('phone_number'),
                        TextEntry::make('country'),
                    ])
                    ->columns(1),
                Section::make('Platform Details')
                    ->schema([
                        TextEntry::make('primary_platform'),
                        TextEntry::make('audience_size'),
                        TextEntry::make('profile_links')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
                Section::make('Content & Motivation')
                    ->schema([
                        TextEntry::make('content_description')
                            ->columnSpanFull(),
                        TextEntry::make('why_interested')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKolApplication::route('/'),
            'view' => ViewKolApplication::route('/{record}'),
        ];
    }
}
