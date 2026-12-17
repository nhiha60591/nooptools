<?php

namespace App\Support\Translation;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Sends translation prompts to the Claude Messages API, several at a time.
 */
class ClaudeTranslator
{
    public const ENDPOINT = 'https://api.anthropic.com/v1/messages';

    public const API_VERSION = '2026-10-21';

    public const FALLBACK_BETA = 'server-side-fallback-2026-07-01';

    public function __construct(
        private string $apiKey,
        private string $model,
        private string $effort,
        private bool $fallbacks,
    ) {}

    public static function fromConfig(): self
    {
        $config = config('locales.translation');

        if (! is_string($config['api_key'] ?? null) || $config['api_key'] === '') {
            throw new RuntimeException('Set ANTHROPIC_API_KEY in .env to generate translations.');
        }

        return new self($config['api_key'], (string) $config['model'], (string) $config['effort'], (bool) $config['fallbacks']);
    }

    /**
     * Send every request concurrently and return each reply's text, or the reason it failed.
     *
     * @param  array<string, array{system: string, prompt: string, schema?: array<string, mixed>}>  $requests
     * @return array{texts: array<string, string>, errors: array<string, string>}
     */
    public function send(array $requests, int $concurrency): array
    {
        if ($requests === []) {
            return ['texts' => [], 'errors' => []];
        }

        $responses = Http::pool(fn (Pool $pool): array => collect($requests)
            ->map(fn (array $request, string $id) => $pool->as($id)
                ->withHeaders($this->headers())
                ->timeout(600)
                ->post(self::ENDPOINT, $this->body($request)))
            ->values()
            ->all(), concurrency: max(1, $concurrency));

        $texts = [];
        $errors = [];

        foreach (array_keys($requests) as $id) {
            try {
                $texts[$id] = $this->textOf($responses[$id] ?? null);
            } catch (Throwable $exception) {
                $errors[$id] = $exception->getMessage();
            }
        }

        return ['texts' => $texts, 'errors' => $errors];
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return array_filter([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => self::API_VERSION,
            'anthropic-beta' => $this->fallbacks ? self::FALLBACK_BETA : null,
        ]);
    }

    /**
     * @param  array{system: string, prompt: string, schema?: array<string, mixed>}  $request
     * @return array<string, mixed>
     */
    private function body(array $request): array
    {
        $outputConfig = ['effort' => $this->effort];

        if (isset($request['schema'])) {
            $outputConfig['format'] = ['type' => 'json_schema', 'schema' => $request['schema']];
        }

        return array_filter([
            'model' => $this->model,
            'max_tokens' => 16000,
            'system' => $request['system'],
            'messages' => [['role' => 'user', 'content' => $request['prompt']]],
            'output_config' => $outputConfig,
            'fallbacks' => $this->fallbacks ? 'default' : null,
        ], fn (mixed $value): bool => $value !== null);
    }

    private function textOf(mixed $response): string
    {
        if ($response instanceof Throwable) {
            throw $response;
        }

        if (! $response instanceof Response) {
            throw new RuntimeException('No response.');
        }

        if ($response->failed()) {
            throw new RuntimeException("HTTP {$response->status()}: ".mb_substr($response->body(), 0, 300));
        }

        $stopReason = $response->json('stop_reason');

        if ($stopReason !== 'end_turn') {
            throw new RuntimeException("Stopped with [{$stopReason}].");
        }

        $content = $response->json('content');

        if (! is_array($content)) {
            throw new RuntimeException('Reply has no content.');
        }

        return collect($content)
            ->where('type', 'text')
            ->pluck('text')
            ->implode('');
    }
}
