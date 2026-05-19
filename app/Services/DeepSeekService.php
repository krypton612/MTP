<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class DeepSeekService
{
    public function generateStream(string $prompt): \Generator
    {
        $stream = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.deepseek.key'),
            'Accept' => 'text/event-stream',
        ])
        ->withOptions(['stream' => true, 'timeout' => 60])
        ->post(rtrim(config('services.deepseek.base_url'), '/') . '/v1/chat/completions', [
            'model' => config('services.deepseek.model'),
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Eres un asistente especializado en redacción académica. Genera contenido descriptivo, claro y conciso en español para sistemas de gestión educativa. Responde únicamente con el contenido solicitado, sin introducción ni cierre.',
                ],
                ['role' => 'user', 'content' => $prompt],
            ],
            'stream' => true,
            'max_tokens' => 512,
            'temperature' => 0.7,
        ]);

        $body = $stream->getBody();

        while (!$body->eof()) {
            $line = $this->readLine($body);

            if (!str_starts_with($line, 'data: ')) {
                continue;
            }

            $data = substr($line, 6);

            if ($data === '[DONE]') {
                return;
            }

            $decoded = json_decode($data, true);
            $content = $decoded['choices'][0]['delta']['content'] ?? null;

            if ($content !== null) {
                yield $content;
            }
        }
    }

    private function readLine($body): string
    {
        $line = '';
        while (!$body->eof()) {
            $char = $body->read(1);
            if ($char === "\n") {
                break;
            }
            $line .= $char;
        }
        return rtrim($line, "\r");
    }
}
