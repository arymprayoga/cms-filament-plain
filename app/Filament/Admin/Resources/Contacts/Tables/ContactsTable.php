<?php

namespace App\Filament\Admin\Resources\Contacts\Tables;

use App\Filament\Admin\Resources\Contacts\ContactResource;
use App\Models\Contact;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                BadgeColumn::make('inquiry_type')
                    ->colors([
                        'general' => 'gray',
                        'support' => 'warning',
                        'sales' => 'success',
                        'partnership' => 'info',
                    ]),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->recordUrl(fn (Contact $record): string => ContactResource::getUrl('view', ['record' => $record]))
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('inquiry_type')
                    ->options(array_combine(
                        Contact::INQUIRY_TYPES,
                        array_map('ucfirst', Contact::INQUIRY_TYPES)
                    )),
            ]);
    }
}
