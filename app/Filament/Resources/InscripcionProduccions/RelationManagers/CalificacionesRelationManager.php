<?php

namespace App\Filament\Resources\InscripcionProduccions\RelationManagers;

use App\Models\Calificacion;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use App\Filament\Actions\AiGenerateAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CalificacionesRelationManager extends RelationManager
{
    protected static string $relationship = 'calificaciones';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('periodo_evaluacion_id')
                    ->label('Período de evaluación')
                    ->relationship('periodoEvaluacion', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                TextInput::make('valor')
                    ->label('Nota')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->step(0.01)
                    ->suffix('/100'),
                MarkdownEditor::make('observacion')
                    ->label('Observación')
                    ->nullable()
                    ->columnSpanFull()
                    ->hintActions([
                        AiGenerateAction::forField('observacion', 'observación de calificación', 'Ej: Observaciones sobre el desempeño del estudiante en este período de evaluación...'),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('valor')
            ->columns([
                TextColumn::make('valor')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->before(function (array $data): void {
                        $inscripcionId = $this->getOwnerRecord()->getKey();

                        if (Calificacion::where([
                            'inscripcion_id'        => $inscripcionId,
                            'periodo_evaluacion_id' => $data['periodo_evaluacion_id'],
                        ])->exists()) {
                            Notification::make()
                                ->title('Calificación duplicada')
                                ->body('Ya existe una calificación para este período de evaluación.')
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
