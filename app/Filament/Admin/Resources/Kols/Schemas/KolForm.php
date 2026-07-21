<?php

namespace App\Filament\Admin\Resources\Kols\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class KolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('KOL Details')
                    ->schema([
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $set('slug', Str::slug($state).'-'.random_int(1000, 9999));
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                table: 'kols',
                                column: 'slug',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule) => $rule->where('domain_slug', filament()->getTenant()->slug),
                            ),
                        TextInput::make('video')
                            ->label('Video URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://...'),
                        Textarea::make('caption')
                            ->nullable()
                            ->maxLength(1000)
                            ->rows(3),
                    ]),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('thumbnail')
                            ->label('Thumbnail')
                            ->collection('thumbnail')
                            ->disk('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(10240)
                            ->visibility('public')
                            ->nullable(),
                        SpatieMediaLibraryFileUpload::make('video_file')
                            ->label('Video File')
                            ->collection('video')
                            ->disk('public')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/avi', 'video/quicktime', 'image/gif'])
                            ->maxSize(51200)
                            ->visibility('public')
                            ->nullable(),
                    ]),
                Section::make('Settings')
                    ->schema([
                        Toggle::make('featured')
                            ->default(false)
                            ->disabled(),
                        Toggle::make('is_active')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ]),
            ]);
    }
}
