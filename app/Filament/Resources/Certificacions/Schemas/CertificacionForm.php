<?php

namespace App\Filament\Resources\Certificacions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información')
                    ->description('Datos de la certificación')
                    ->icon('heroicon-o-document-check')
                    ->columns(2)
                    ->schema([
                        Select::make('estudiante_id')
                            ->label('Estudiante')
                            ->relationship('estudiante', 'codigo', fn ($query) => $query->with('persona'))
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->codigo} — {$record->persona->nombre} {$record->persona->apellido}")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                        Select::make('curso_id')
                            ->label('Curso')
                            ->relationship('curso', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false),
                        TextInput::make('codigo')
                            ->label('Código del certificado')
                            ->disabled()
                            ->dehydrated(false)
                            ->hiddenOn('create')
                            ->placeholder('Se genera automáticamente'),
                        DatePicker::make('fecha_emision')
                            ->label('Fecha de emisión')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false),
                    ]),
                Section::make('Documento')
                    ->description('Archivo del certificado')
                    ->icon('heroicon-o-document')
                    ->columns(1)
                    ->schema([
                        FileUpload::make('url_documento')
                            ->label('Archivo')
                            ->nullable()
                            ->directory('certificaciones')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
