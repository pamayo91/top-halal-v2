<?php

namespace App\Services\Ai;

interface EditorialWatchProvider
{
    /** Performs a bounded research request. It must never persist business data. */
    public function watch(array $request): array;
}
