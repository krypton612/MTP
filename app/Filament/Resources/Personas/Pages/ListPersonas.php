<?php

namespace App\Filament\Resources\Personas\Pages;

use App\Filament\Resources\Personas\PersonaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPersonas extends ListRecords
{
    protected static string $resource = PersonaResource::class;

    protected ?string $subheading = 'Datos personales de estudiantes, profesores y usuarios';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
