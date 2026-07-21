<?php

namespace App\Filament\Admin\Resources\KolApplications\Tables;

use App\Filament\Admin\Resources\KolApplications\KolApplicationResource;
use App\Jobs\SendKolApplicationEmailJob;
use App\Models\EmailSetting;
use App\Models\KolApplication;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KolApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('full_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                BadgeColumn::make('primary_platform')
                    ->colors([
                        'TikTok' => 'info',
                        'Instagram' => 'warning',
                        'YouTube' => 'danger',
                        'Facebook' => 'info',
                        'Twitter' => 'gray',
                        'LinkedIn' => 'primary',
                        'Other' => 'gray',
                    ]),
                TextColumn::make('audience_size')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->recordUrl(fn (KolApplication $record): string => KolApplicationResource::getUrl('view', ['record' => $record]))
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('primary_platform')
                    ->options([
                        'TikTok' => 'TikTok',
                        'Instagram' => 'Instagram',
                        'YouTube' => 'YouTube',
                        'Facebook' => 'Facebook',
                        'Twitter' => 'Twitter',
                        'LinkedIn' => 'LinkedIn',
                        'Other' => 'Other',
                    ]),
            ])
            ->recordActions([
                Action::make('sendEmail')
                    ->label('Send Email')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->color('primary')
                    ->schema([
                        Select::make('email_setting_id')
                            ->label('Email Template')
                            ->options(
                                fn (): array => EmailSetting::forKolApplications()
                                    ->active()
                                    ->ordered()
                                    ->pluck('subject', 'id')
                                    ->toArray()
                            )
                            ->required()
                            ->helperText('Only active KOL Application email settings are shown.'),
                    ])
                    ->action(function (array $data, KolApplication $record): void {
                        $emailSetting = EmailSetting::find($data['email_setting_id']);

                        if (! $emailSetting) {
                            Notification::make()
                                ->warning()
                                ->title('Email template not found')
                                ->body('The selected email template could not be found.')
                                ->send();

                            return;
                        }

                        SendKolApplicationEmailJob::dispatch($record, $emailSetting);
                    })
                    ->successNotificationTitle('Email queued for sending.'),
            ]);
    }
}
