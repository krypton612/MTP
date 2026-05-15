<?php

namespace App\Filament\Resources\PlanCurriculars\Pages;

use App\Filament\Resources\PlanCurriculars\PlanCurricularResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPlanCurriculars extends ListRecords
{
    protected static string $resource = PlanCurricularResource::class;

    protected ?string $subheading = 'Planes de estudio por carrera y año académico';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
