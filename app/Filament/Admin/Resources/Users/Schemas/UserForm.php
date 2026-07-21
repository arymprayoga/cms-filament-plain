<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Details')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->required()
                            ->email()
                            ->maxLength(255)
                            ->unique(
                                table: 'users',
                                column: 'email',
                                ignoreRecord: true,
                            ),
                    ]),

                Section::make('Security')
                    ->schema([
                        TextInput::make('password')
                            ->password()
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->revealable()
                            ->helperText('Leave blank to keep the current password.'),
                    ]),

                Section::make('Role')
                    ->schema([
                        Select::make('roles')
                            ->label('Role')
                            ->multiple()
                            ->options(Role::pluck('name', 'name'))
                            ->default(['user'])
                            ->live()
                            ->helperText('The admin role bypasses all resource permission checks.'),
                    ]),

                Section::make('Resource Permissions')
                    ->schema([
                        CheckboxList::make('resource_permissions')
                            ->label('Resources')
                            ->options(
                                Permission::where('name', 'not like', 'domain:%')
                                    ->pluck('name', 'name')
                                    ->mapWithKeys(fn (string $item, string $key): array => [
                                        $key => str_replace('_', ' ', ucwords($item, '_')),
                                    ])
                            )
                            ->bulkToggleable()
                            ->columns(3)
                            ->searchable()
                            ->visible(
                                fn (callable $get): bool => ! in_array('admin', $get('roles') ?? []),
                            )
                            ->helperText('Admins automatically have access to all resources.'),
                    ]),

                Section::make('Domain Permissions')
                    ->schema([
                        CheckboxList::make('domain_permissions')
                            ->label('Domains')
                            ->options(
                                Permission::where('name', 'like', 'domain:%')
                                    ->pluck('name', 'name')
                                    ->mapWithKeys(function (string $item): array {
                                        $slug = str_replace('domain:', '', $item);

                                        return [$item => strtoupper($slug)];
                                    })
                            )
                            ->bulkToggleable()
                            ->columns(3)
                            ->searchable(),
                    ]),
            ]);
    }
}
