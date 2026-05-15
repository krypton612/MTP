<?php

namespace App\Filament\Resources\PeriodosEvaluacions\Pages;

use App\Filament\Resources\PeriodosEvaluacions\PeriodosEvaluacionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPeriodosEvaluacion extends EditRecord
{
    protected static string $resource = PeriodosEvaluacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
