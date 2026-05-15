<?php

namespace App\Filament\Resources\PlanCurriculars\Pages;

use App\Filament\Resources\PlanCurriculars\PlanCurricularResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPlanCurricular extends EditRecord
{
    protected static string $resource = PlanCurricularResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
