<?php

namespace App\Filament\Admin\Resources\BusinessApplications;

use App\Filament\Admin\Resources\BusinessApplications\Pages\ListBusinessApplication;
use App\Filament\Admin\Resources\BusinessApplications\Pages\ViewBusinessApplication;
use App\Filament\Admin\Resources\BusinessApplications\Tables\BusinessApplicationsTable;
use App\Models\BusinessApplication;
use App\Models\Domain;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BusinessApplicationResource extends Resource
{
    protected static ?string $model = BusinessApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static ?string $navigationLabel = 'Business Applications';

    protected static ?string $modelLabel = 'Business Application';

    protected static ?string $pluralModelLabel = 'Business Applications';

    public static function table(Table $table): Table
    {
        return BusinessApplicationsTable::configure($table);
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
                Section::make('Company Information')
                    ->schema([
                        TextEntry::make('company_name'),
                        TextEntry::make('business_type'),
                        TextEntry::make('company_website'),
                    ])
                    ->columns(1),
                Section::make('Contact Information')
                    ->schema([
                        TextEntry::make('contact_person'),
                        TextEntry::make('business_email'),
                        TextEntry::make('country'),
                        TextEntry::make('sales_channel'),
                    ])
                    ->columns(1),
                Section::make('Brands Carried')
                    ->schema([
                        TextEntry::make('brands_carried')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinessApplication::route('/'),
            'view' => ViewBusinessApplication::route('/{record}'),
        ];
    }
}
