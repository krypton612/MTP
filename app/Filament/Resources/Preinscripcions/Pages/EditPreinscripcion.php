<?php

namespace App\Filament\Resources\Preinscripcions\Pages;

use App\Filament\Resources\Preinscripcions\PreinscripcionResource;
use App\Models\Estado;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPreinscripcion extends EditRecord
{
    protected static string $resource = PreinscripcionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('aprobar')
                ->label('Aprobar')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Aprobar preinscripción')
                ->modalDescription('Se creará o actualizará el registro del estudiante con los datos de esta solicitud.')
                ->modalSubmitActionLabel('Aprobar')
                ->visible(fn () => $this->record->estado?->nombre !== 'Aprobado')
                ->action(function () {
                    $estado = Estado::where('nombre', 'Aprobado')
                        ->where('tipo', 'preinscripcion')
                        ->first();

                    if (! $estado) {
                        Notification::make()
                            ->title('Estado "Aprobado" no encontrado')
                            ->body('Verifica que exista el estado Aprobado para preinscripciones.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $this->record->estado_id = $estado->id;
                    $this->record->save();

                    Notification::make()
                        ->title('Preinscripción aprobada')
                        ->body('El registro del estudiante ha sido creado o actualizado.')
                        ->success()
                        ->send();

                    $this->refreshFormData(['estado_id']);
                }),
            Action::make('rechazar')
                ->label('Rechazar')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->estado?->nombre === 'Pendiente')
                ->action(function () {
                    $estado = Estado::where('nombre', 'Rechazado')
                        ->where('tipo', 'preinscripcion')
                        ->first();

                    if ($estado) {
                        $this->record->estado_id = $estado->id;
                        $this->record->save();
                    }

                    Notification::make()
                        ->title('Preinscripción rechazada')
                        ->warning()
                        ->send();

                    $this->refreshFormData(['estado_id']);
                }),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
