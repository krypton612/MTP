<?php

namespace App\Filament\Resources\Grupos\Pages;

use App\Filament\Resources\Grupos\GrupoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGrupos extends ListRecords
{
    protected static string $resource = GrupoResource::class;

    protected ?string $subheading = 'Secciones de cursos por período académico';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
