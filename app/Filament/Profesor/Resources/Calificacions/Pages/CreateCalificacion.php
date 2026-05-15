<?php

namespace App\Filament\Profesor\Resources\Calificacions\Pages;

use App\Filament\Profesor\Resources\Calificacions\CalificacionResource;
use App\Models\Calificacion;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCalificacion extends CreateRecord
{
    protected static string $resource = CalificacionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $exists = Calificacion::where([
            'inscripcion_id'        => $data['inscripcion_id'],
            'periodo_evaluacion_id' => $data['periodo_evaluacion_id'],
        ])->exists();

        if ($exists) {
            Notification::make()
                ->title('Calificación duplicada')
                ->body('Ya existe una calificación para esta inscripción en el período de evaluación seleccionado.')
                ->danger()
                ->send();

            $this->halt();
        }

        return parent::handleRecordCreation($data);
    }
}
