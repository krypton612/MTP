<?php

namespace App\Filament\Resources\CursoPlans\Pages;

use App\Filament\Resources\CursoPlans\CursoPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCursoPlans extends ListRecords
{
    protected static string $resource = CursoPlanResource::class;

    protected ?string $subheading = 'Cursos asignados a planes curriculares por semestre';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
