<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Resources\Users\Pages\CreateUser;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre de usuario')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof CreateUser)
                    ->minLength(8)
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->placeholder(fn ($livewire) => $livewire instanceof CreateUser ? null : 'Dejar vacío para no cambiar'),

                Select::make('persona_id')
                    ->label('Persona vinculada')
                    ->relationship('persona', 'nombre')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellido} — CI: {$record->ci}")
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Select::make('estado_id')
                    ->label('Estado')
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'usuario'))
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Select::make('roles')
                    ->label('Roles')
                    ->multiple()
                    ->relationship('roles', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
