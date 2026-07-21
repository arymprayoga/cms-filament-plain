<?php

namespace App\Filament\Admin\Resources\KolApplications\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KolApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->schema([
                        TextInput::make('full_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->required()
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone_number')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('country')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(1),
                Section::make('Platform Details')
                    ->schema([
                        Select::make('primary_platform')
                            ->required()
                            ->options([
                                'TikTok' => 'TikTok',
                                'Instagram' => 'Instagram',
                                'YouTube' => 'YouTube',
                                'Facebook' => 'Facebook',
                                'Twitter' => 'Twitter',
                                'LinkedIn' => 'LinkedIn',
                                'Other' => 'Other',
                            ]),
                        TextInput::make('audience_size')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('profile_links')
                            ->required()
                            ->rows(4)
                            ->hint('Max 1000 characters'),
                    ])
                    ->columns(1),
                Section::make('Content & Motivation')
                    ->schema([
                        Textarea::make('content_description')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull()
                            ->hint('Max 1000 characters'),
                        Textarea::make('why_interested')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull()
                            ->hint('Max 1000 characters'),
                    ])
                    ->columns(1),
            ]);
    }
}
