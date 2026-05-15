<?php

namespace App\Filament\Resources\Calificacions\Pages;

use App\Filament\Resources\Calificacions\CalificacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCalificacions extends ListRecords
{
    protected static string $resource = CalificacionResource::class;

    protected ?string $subheading = 'Notas de estudiantes por período de evaluación';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
