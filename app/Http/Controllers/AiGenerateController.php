<?php

namespace App\Http\Controllers;

use App\Services\DeepSeekService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiGenerateController extends Controller
{
    public function __construct(private DeepSeekService $service) {}

    public function generate(Request $request): StreamedResponse
    {
        $request->validate([
            'prompt' => ['required', 'string', 'max:600'],
        ]);

        $key = 'ai_gen_' . auth()->id();

        if (Cache::has($key)) {
            return $this->streamEvent(['error' => 'rate_limited', 'message' => 'Debes esperar 30 segundos entre generaciones.']);
        }

        Cache::put($key, true, now()->addSeconds(30));

        $prompt = $request->string('prompt')->toString();

        return response()->stream(function () use ($prompt): void {
            try {
                foreach ($this->service->generateStream($prompt) as $chunk) {
                    echo 'data: ' . json_encode(['content' => $chunk]) . "\n\n";
                    ob_flush();
                    flush();
                }
                echo "data: [DONE]\n\n";
                flush();
            } catch (\Throwable $exception) {
                echo 'data: ' . json_encode(['error' => 'api_error', 'message' => 'Error al conectar con la IA: ' . $exception->getMessage()]) . "\n\n";
                echo "data: [DONE]\n\n";
                flush();
            }
        }, 200, [
            'Content-Type'     => 'text/event-stream',
            'Cache-Control'    => 'no-cache',
            'X-Accel-Buffering' => 'no',
            'Connection'       => 'keep-alive',
        ]);
    }

    private function streamEvent(array $payload): StreamedResponse
    {
        return response()->stream(function () use ($payload): void {
            echo 'data: ' . json_encode($payload) . "\n\n";
            echo "data: [DONE]\n\n";
            flush();
        }, 200, [
            'Content-Type'  => 'text/event-stream',
            'Cache-Control' => 'no-cache',
        ]);
    }
}
