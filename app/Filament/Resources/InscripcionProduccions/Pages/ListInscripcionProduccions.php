<?php

namespace App\Filament\Resources\InscripcionProduccions\Pages;

use App\Filament\Resources\InscripcionProduccions\InscripcionProduccionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInscripcionProduccions extends ListRecords
{
    protected static string $resource = InscripcionProduccionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
