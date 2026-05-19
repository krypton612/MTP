<?php

namespace App\Filament\Resources\Estudiantes\RelationManagers;

use App\Models\InscripcionProduccion;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InscripcionesRelationManager extends RelationManager
{
    protected static string $relationship = 'inscripciones';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('grupo_id')
                    ->label('Grupo')
                    ->relationship('grupo', 'nombre', fn ($query) => $query->with('curso'))
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} — {$record->curso->nombre}")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                DatePicker::make('fecha_inscripcion')
                    ->label('Fecha de inscripción')
                    ->required(),
                Select::make('estado_id')
                    ->label('Estado')
                    ->relationship('estado', 'nombre', fn ($query) => $query->where('tipo', 'inscripcion'))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                MarkdownEditor::make('observacion')
                    ->label('Observación')
                    ->nullable()
                    ->columnSpanFull()
                    ->hintActions([
                        AiGenerateAction::forField('observacion', 'observación de inscripción', 'Ej: Observaciones sobre la inscripción de este estudiante...'),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('grupo.nombre')
            ->columns([
                TextColumn::make('grupo.nombre')
                    ->label('Grupo')
                    ->searchable(),
                TextColumn::make('fecha_inscripcion')
                    ->label('Fecha de inscripción')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('estado.nombre')
                    ->label('Estado')
                    ->sortable(),
                TextColumn::make('observacion')
                    ->label('Observación')
                    ->limit(50),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->before(function (array $data): void {
                        $estudianteId = $this->getOwnerRecord()->getKey();

                        if (InscripcionProduccion::where([
                            'estudiante_id' => $estudianteId,
                            'grupo_id'      => $data['grupo_id'],
                        ])->exists()) {
                            Notification::make()
                                ->title('Inscripción duplicada')
                                ->body('El estudiante ya está inscrito en este grupo.')
                                ->danger()
                                ->send();

                            $this->halt();
                        }
                    }),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
