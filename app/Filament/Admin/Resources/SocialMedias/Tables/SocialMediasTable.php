<?php

namespace App\Filament\Admin\Resources\SocialMedias\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SocialMediasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('whatsapp_url')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('wechat_url')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('email')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('phone')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('tiktok_url')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('facebook_url')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('linkedin_url')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('instagram_url')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
