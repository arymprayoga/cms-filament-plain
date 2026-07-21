<?php

namespace App\Filament\Admin\Resources\HeroSlides\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Content')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                table: 'hero_slides',
                                column: 'slug',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule) => $rule->where('domain_slug', filament()->getTenant()->slug),
                            ),
                        Textarea::make('description')
                            ->rows(2)
                            ->disabled(),
                        TextInput::make('link')
                            ->label('CTA Link')
                            ->disabled()
                            ->maxLength(255),
                        TextInput::make('button_text')
                            ->label('Button Text')
                            ->default('Learn More')
                            ->disabled()
                            ->maxLength(100),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first'),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Only active slides are shown on the website'),
                    ]),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('featured_image')
                            ->collection('featured_image')
                            ->disk('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(10240)
                            ->visibility('public')
                            ->required(),
                    ]),
            ]);
    }
}
