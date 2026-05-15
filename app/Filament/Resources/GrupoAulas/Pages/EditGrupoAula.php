<?php

namespace App\Filament\Resources\GrupoAulas\Pages;

use App\Filament\Resources\GrupoAulas\GrupoAulaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditGrupoAula extends EditRecord
{
    protected static string $resource = GrupoAulaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
