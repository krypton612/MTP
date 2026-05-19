<?php

namespace App\Filament\Actions;

use Filament\Actions\Action;

class AiGenerateAction
{
    public static function forField(string $fieldName, string $label = 'contenido', string $placeholder = ''): Action
    {
        $defaultPrompt = match (true) {
            str_contains($fieldName, 'descripcion') => '',
            str_contains($fieldName, 'observacion') => '',
            default => '',
        };

        return Action::make('ai_' . $fieldName)
            ->label('✨ IA')
            ->icon('heroicon-m-sparkles')
            ->color('warning')
            ->outlined()
            ->button()
            ->modalHeading('Generar ' . $label . ' con IA')
            ->modalDescription('La IA generará contenido en español basado en el texto que le indiques.')
            ->modalContent(fn () => view('filament.actions.ai-generate-modal', [
                'fieldName'     => $fieldName,
                'defaultPrompt' => $defaultPrompt,
                'placeholder'   => $placeholder ?: 'Describe qué debe contener este campo...',
            ]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Cerrar')
            ->slideOver();
    }
}
