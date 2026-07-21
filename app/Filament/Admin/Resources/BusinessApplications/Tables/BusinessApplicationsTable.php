<?php

namespace App\Filament\Admin\Resources\BusinessApplications\Tables;

use App\Filament\Admin\Resources\BusinessApplications\BusinessApplicationResource;
use App\Jobs\SendBusinessApplicationEmailJob;
use App\Models\BusinessApplication;
use App\Models\EmailSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BusinessApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('company_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('business_type')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contact_person')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('business_email')
                    ->searchable(),
                TextColumn::make('country')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sales_channel')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->recordUrl(fn (BusinessApplication $record): string => BusinessApplicationResource::getUrl('view', ['record' => $record]))
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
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
                                fn (): array => EmailSetting::forBusinessApplications()
                                    ->active()
                                    ->ordered()
                                    ->pluck('subject', 'id')
                                    ->toArray()
                            )
                            ->required()
                            ->helperText('Only active Business Application email settings are shown.'),
                    ])
                    ->action(function (array $data, BusinessApplication $record): void {
                        $emailSetting = EmailSetting::find($data['email_setting_id']);

                        if (! $emailSetting) {
                            return;
                        }

                        SendBusinessApplicationEmailJob::dispatch($record, $emailSetting);
                    })
                    ->successNotificationTitle('Email queued for sending.'),
            ]);
    }
}
