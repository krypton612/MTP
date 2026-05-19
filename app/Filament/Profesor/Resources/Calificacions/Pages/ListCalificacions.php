<?php

namespace App\Filament\Profesor\Resources\Calificacions\Pages;

use App\Filament\Profesor\Resources\Calificacions\CalificacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListCalificacions extends ListRecords
{
    protected static string $resource = CalificacionResource::class;

    protected ?string $subheading = 'Calificaciones de los estudiantes en tus grupos';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Registrar calificación'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'todos'      => Tab::make('Todos'),
            'aprobados'  => Tab::make('Aprobados')
                ->icon('heroicon-o-check-circle')
                ->query(fn ($query) => $query->where('calificacions.valor', '>=', 51)),
            'reprobados' => Tab::make('Reprobados')
                ->icon('heroicon-o-x-circle')
                ->query(fn ($query) => $query->where('calificacions.valor', '<', 51)),
        ];
    }
}
