<?php

namespace App\Services\Ai;

use RuntimeException;

class UnavailableEditorialWatchProvider implements EditorialWatchProvider
{
    public function watch(array $request): array
    {
        throw new RuntimeException('OpenAI is not configured. Set OPENAI_API_KEY only in the secured preproduction environment before running editorial:watch.');
    }
}
