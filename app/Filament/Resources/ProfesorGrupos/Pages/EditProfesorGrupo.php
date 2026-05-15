<?php

namespace App\Filament\Resources\ProfesorGrupos\Pages;

use App\Filament\Resources\ProfesorGrupos\ProfesorGrupoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProfesorGrupo extends EditRecord
{
    protected static string $resource = ProfesorGrupoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
