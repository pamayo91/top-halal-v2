<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiEditorialWatchProvider implements EditorialWatchProvider
{
    public function watch(array $request): array
    {
        $timeout = (int) config('editorial-watch.timeout');
        try {
            $response = Http::acceptJson()
                ->withToken((string) config('services.openai.api_key'))
                ->connectTimeout(min(15, $timeout))
                ->timeout($timeout)
                ->retry(1, 250, throw: false)
                ->post(rtrim((string) config('services.openai.base_url'), '/').'/responses', $request);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('OpenAI request timed out or could not connect.', 0, $exception);
        }

        if (! $response->successful()) {
            $status = $response->status();
            $message = (string) data_get($response->json(), 'error.message', 'OpenAI request failed.');
            if ($status === 401) $message = 'OpenAI authentication failed; verify the secured server-side key.';
            if ($status === 429) $message = 'OpenAI quota or rate limit prevented this run.';
            throw new RuntimeException('OpenAI API error '.$status.': '.$message);
        }

        $payload = $response->json();
        if (! is_array($payload) || ! isset($payload['id'], $payload['output'])) {
            throw new RuntimeException('OpenAI returned a malformed Responses API payload.');
        }

        return $payload;
    }
}
