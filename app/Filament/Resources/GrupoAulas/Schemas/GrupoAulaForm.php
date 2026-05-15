<?php

namespace App\Filament\Resources\GrupoAulas\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class GrupoAulaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Asignación')
                    ->description('Relación entre grupo y aula')
                    ->icon('heroicon-o-link')
                    ->columns(2)
                    ->schema([
                        Select::make('grupo_id')
                            ->label('Grupo')
                            ->relationship('grupo', 'nombre', fn ($query) => $query->with('curso'))
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} — {$record->curso->nombre}")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                        Select::make('aula_id')
                            ->label('Aula')
                            ->relationship('aula', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                    ]),
                Section::make('Horario')
                    ->description('Día y hora de la clase')
                    ->icon('heroicon-o-clock')
                    ->columns(3)
                    ->schema([
                        Select::make('dia_semana')
                            ->label('Día de la semana')
                            ->options([
                                'Lunes'     => 'Lunes',
                                'Martes'    => 'Martes',
                                'Miércoles' => 'Miércoles',
                                'Jueves'    => 'Jueves',
                                'Viernes'   => 'Viernes',
                                'Sábado'    => 'Sábado',
                                'Domingo'   => 'Domingo',
                            ])
                            ->required()
                            ->native(false),
                        TimePicker::make('hora_inicio')
                            ->label('Hora de inicio')
                            ->required()
                            ->seconds(false),
                        TimePicker::make('hora_fin')
                            ->label('Hora de fin')
                            ->required()
                            ->seconds(false),
                    ]),
            ]);
    }
}
