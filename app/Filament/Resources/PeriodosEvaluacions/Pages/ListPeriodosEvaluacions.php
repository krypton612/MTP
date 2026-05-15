<?php

namespace App\Filament\Resources\PeriodosEvaluacions\Pages;

use App\Filament\Resources\PeriodosEvaluacions\PeriodosEvaluacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPeriodosEvaluacions extends ListRecords
{
    protected static string $resource = PeriodosEvaluacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
