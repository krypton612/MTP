<?php

namespace App\Filament\Resources\InscripcionProduccions\Pages;

use App\Filament\Resources\InscripcionProduccions\InscripcionProduccionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditInscripcionProduccion extends EditRecord
{
    protected static string $resource = InscripcionProduccionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
