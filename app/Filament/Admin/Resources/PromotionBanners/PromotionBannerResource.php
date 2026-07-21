<?php

namespace App\Filament\Admin\Resources\PromotionBanners;

use App\Filament\Admin\Resources\PromotionBanners\Pages\CreatePromotionBanner;
use App\Filament\Admin\Resources\PromotionBanners\Pages\EditPromotionBanner;
use App\Filament\Admin\Resources\PromotionBanners\Pages\ListPromotionBanners;
use App\Filament\Admin\Resources\PromotionBanners\Schemas\PromotionBannerForm;
use App\Filament\Admin\Resources\PromotionBanners\Tables\PromotionBannersTable;
use App\Models\Domain;
use App\Models\PromotionBanner;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PromotionBannerResource extends Resource
{
    protected static ?string $model = PromotionBanner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $navigationLabel = 'Promotion Banners';

    protected static ?string $modelLabel = 'Promotion Banner';

    protected static ?string $pluralModelLabel = 'Promotion Banners';

    public static function form(Schema $schema): Schema
    {
        return PromotionBannerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PromotionBannersTable::configure($table);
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
            'index' => ListPromotionBanners::route('/'),
            'create' => CreatePromotionBanner::route('/create'),
            'edit' => EditPromotionBanner::route('/{record}/edit'),
        ];
    }
}
