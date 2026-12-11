<?php

namespace App\Console\Commands;

use App\Services\Ai\EditorialWatchService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class EditorialWatchCommand extends Command
{
    protected $signature = 'editorial:watch {--hours=48} {--extended-days=7} {--limit=5} {--min-score=75} {--max-cost=1} {--json} {--dry-run}';
    protected $description = 'Experimental, non-persisting OpenAI editorial watch. Writes private technical reports only.';

    public function handle(EditorialWatchService $watch): int
    {
        try {
            $result = $watch->run(['hours' => $this->option('hours'), 'extended_days' => $this->option('extended-days'), 'limit' => $this->option('limit'), 'min_score' => $this->option('min-score'), 'max_cost' => $this->option('max-cost')]);
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }
        $stamp = now('UTC')->format('Ymd-His'); $directory = trim((string) config('editorial-watch.report_directory'), '/');
        $json = $directory.'/watch-'.$stamp.'.json'; $markdown = $directory.'/watch-'.$stamp.'.md';
        Storage::disk('local')->put($json, json_encode($result['report'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");
        Storage::disk('local')->put($markdown, $result['markdown']);
        if ($this->option('json')) $this->line(json_encode($result['report'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)); else $this->line($result['markdown']);
        $this->info("Private reports written to storage/app/{$json} and storage/app/{$markdown}. No business data was changed.");
        return self::SUCCESS;
    }
}
