<?php

namespace App\Filament\Resources\InscripcionProduccions\Pages;

use App\Filament\Resources\InscripcionProduccions\InscripcionProduccionResource;
use App\Models\InscripcionProduccion;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateInscripcionProduccion extends CreateRecord
{
    protected static string $resource = InscripcionProduccionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $exists = InscripcionProduccion::where([
            'estudiante_id' => $data['estudiante_id'],
            'grupo_id'      => $data['grupo_id'],
        ])->exists();

        if ($exists) {
            Notification::make()
                ->title('Inscripción duplicada')
                ->body('El estudiante ya está inscrito en este grupo.')
                ->danger()
                ->send();

            $this->halt();
        }

        return parent::handleRecordCreation($data);
    }
}
