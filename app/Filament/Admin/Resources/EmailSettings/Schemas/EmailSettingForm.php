<?php

namespace App\Filament\Admin\Resources\EmailSettings\Schemas;

use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class EmailSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Content')
                    ->schema([
                        TextInput::make('subject')
                            ->required()
                            ->maxLength(255),
                        CodeEditor::make('body')
                            ->required()
                            ->language(Language::Html)
                            ->columnSpanFull()
                            ->helperText(fn (Get $get): string => match ($get('type')) {
                                'kol_application' => 'Available variables: {{full_name}}, {{email}}, {{phone_number}}, {{country}}, {{primary_platform}}, {{profile_links}}, {{content_description}}, {{audience_size}}, {{why_interested}}',
                                'business_application' => 'Available variables: {{company_name}}, {{business_type}}, {{contact_person}}, {{business_email}}, {{country}}, {{sales_channel}}, {{company_website}}, {{brands_carried}}',
                                default => 'Available variables depend on the selected type.',
                            }),
                        TextInput::make('cc')
                            ->label('CC')
                            ->email()
                            ->nullable()
                            ->maxLength(255),
                    ]),
                Section::make('Settings')
                    ->schema([
                        Select::make('type')
                            ->required()
                            ->live()
                            ->default('general')
                            ->options([
                                'general' => 'General',
                                'kol_application' => 'KOL Application',
                                'business_application' => 'Business Application',
                            ]),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first'),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Only active settings are shown on the website'),
                    ]),
            ]);
    }
}
