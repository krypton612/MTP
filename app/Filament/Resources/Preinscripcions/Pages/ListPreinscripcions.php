<?php

namespace App\Filament\Resources\Preinscripcions\Pages;

use App\Filament\Resources\Preinscripcions\PreinscripcionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPreinscripcions extends ListRecords
{
    protected static string $resource = PreinscripcionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
