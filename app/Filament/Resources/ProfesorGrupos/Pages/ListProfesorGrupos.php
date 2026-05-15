<?php

namespace App\Filament\Resources\ProfesorGrupos\Pages;

use App\Filament\Resources\ProfesorGrupos\ProfesorGrupoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfesorGrupos extends ListRecords
{
    protected static string $resource = ProfesorGrupoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
