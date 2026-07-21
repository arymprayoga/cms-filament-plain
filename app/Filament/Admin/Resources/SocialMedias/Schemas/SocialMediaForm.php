<?php

namespace App\Filament\Admin\Resources\SocialMedias\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SocialMediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Social Media Links')
                    ->schema([
                        TextInput::make('whatsapp_url')
                            ->label('WhatsApp URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://wa.me/...'),
                        TextInput::make('wechat_url')
                            ->label('WeChat URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://wechat.com/...'),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('contact@example.com'),
                        TextInput::make('phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('+1 234 567 890'),
                        TextInput::make('tiktok_url')
                            ->label('TikTok URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://tiktok.com/...'),
                        TextInput::make('facebook_url')
                            ->label('Facebook URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://facebook.com/...'),
                        TextInput::make('linkedin_url')
                            ->label('LinkedIn URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://linkedin.com/...'),
                        TextInput::make('instagram_url')
                            ->label('Instagram URL')
                            ->url()
                            ->maxLength(500)
                            ->nullable()
                            ->placeholder('https://instagram.com/...'),
                    ]),
            ]);
    }
}
