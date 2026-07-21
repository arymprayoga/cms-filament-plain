<?php

namespace App\Filament\Admin\Resources\PartnerNews\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class PartnerNewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Content')
                    ->schema([
                        TextInput::make('company_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                if (! $get('slug') && $state) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('subtitle')
                            ->nullable()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                table: 'partner_news',
                                column: 'slug',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule) => $rule->where('domain_slug', filament()->getTenant()->slug),
                            ),
                        RichEditor::make('content')
                            ->nullable()
                            ->disableToolbarButtons(['attachFiles'])
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('featured_image')
                            ->label('Featured Image')
                            ->collection('featured_image')
                            ->disk('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(10240)
                            ->visibility('public')
                            ->nullable(),
                    ])
                    ->columns(1),

                Section::make('Publishing')
                    ->schema([
                        Select::make('status')
                            ->required()
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                            ])
                            ->default('draft')
                            ->live(),
                        DateTimePicker::make('published_at')
                            ->nullable()
                            ->visible(fn (Get $get): bool => $get('status') === 'published'),
                        Toggle::make('featured')
                            ->default(false)
                            ->live()
                            ->helperText('Only one partner news can be featured at a time'),
                    ])
                    ->columns(1),

                Section::make('Author')
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->default(auth()->id())
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(1),
            ]);
    }
}
