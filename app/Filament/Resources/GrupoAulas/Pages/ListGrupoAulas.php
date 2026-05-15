<?php

namespace App\Filament\Resources\GrupoAulas\Pages;

use App\Filament\Resources\GrupoAulas\GrupoAulaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGrupoAulas extends ListRecords
{
    protected static string $resource = GrupoAulaResource::class;

    protected ?string $subheading = 'Horarios de grupos en aulas específicas';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
