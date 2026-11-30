<?php

namespace App\Console\Commands;

use App\Services\FaviconSettings;
use Illuminate\Console\Command;

class SyncFaviconIcoCommand extends Command
{
    protected $signature = 'favicons:sync-ico';
    protected $description = 'Synchronise /favicon.ico avec le réglage favicon persistant actif.';

    public function handle(FaviconSettings $favicons): int
    {
        $favicons->ensurePersistentDefaults();
        $favicons->syncPublicIco();
        $this->components->info('ICO public synchronisé.');

        return self::SUCCESS;
    }
}
