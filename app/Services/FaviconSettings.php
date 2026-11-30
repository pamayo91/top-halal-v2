<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FaviconSettings
{
    public const SETTINGS_KEY = 'favicons';
    private const CACHE_KEY = 'site.favicons';
    public const SLOTS = [
        'ico' => ['label' => 'Icône de compatibilité', 'extension' => 'ico', 'mime' => 'image/x-icon', 'width' => null, 'height' => null, 'default' => 'favicon.ico'],
        'tab_16' => ['label' => 'Icône d’onglet 16 × 16', 'extension' => 'png', 'mime' => 'image/png', 'width' => 16, 'height' => 16, 'default' => 'favicon-16x16.png'],
        'tab_32' => ['label' => 'Icône d’onglet 32 × 32', 'extension' => 'png', 'mime' => 'image/png', 'width' => 32, 'height' => 32, 'default' => 'favicon-32x32.png'],
        'apple_touch' => ['label' => 'Icône Apple Touch', 'extension' => 'png', 'mime' => 'image/png', 'width' => 180, 'height' => 180, 'default' => 'apple-touch-icon.png'],
        'android_192' => ['label' => 'Icône Android 192 × 192', 'extension' => 'png', 'mime' => 'image/png', 'width' => 192, 'height' => 192, 'default' => 'android-chrome-192x192.png'],
        'android_512' => ['label' => 'Icône Android 512 × 512', 'extension' => 'png', 'mime' => 'image/png', 'width' => 512, 'height' => 512, 'default' => 'android-chrome-512x512.png'],
    ];

    public function values(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            $stored = (array) (Setting::query()->where('key', self::SETTINGS_KEY)->value('value') ?? []);
            $slots = (array) ($stored['slots'] ?? []);

            return collect(self::SLOTS)->mapWithKeys(function (array $definition, string $slot) use ($slots): array {
                $value = (array) ($slots[$slot] ?? []);
                if (($value['path'] ?? null) && Storage::disk('public')->exists($value['path'])) {
                    return [$slot => ['path' => $value['path'], 'checksum' => $value['checksum'], 'bytes' => (int) $value['bytes'], 'mime' => $definition['mime'], 'width' => $definition['width'], 'height' => $definition['height'], 'custom' => true]];
                }
                $path = public_path('images/favicons/'.$definition['default']);
                return [$slot => ['path' => $path, 'checksum' => hash_file('sha256', $path), 'bytes' => filesize($path), 'mime' => $definition['mime'], 'width' => $definition['width'], 'height' => $definition['height'], 'custom' => false]];
            })->all();
        });
    }

    /** @return array<string, array{path: string, checksum: string, bytes: int}> */
    public function ensurePersistentDefaults(): array
    {
        $stored = (array) (Setting::query()->where('key', self::SETTINGS_KEY)->value('value') ?? []);
        $slots = (array) ($stored['slots'] ?? []);
        $disk = Storage::disk('public');
        $changed = false;
        foreach (self::SLOTS as $slot => $definition) {
            if (isset($slots[$slot]['path']) && $disk->exists($slots[$slot]['path'])) continue;
            $source = $slot === 'ico' ? $this->publicIcoPath() : public_path('images/favicons/'.$definition['default']);
            $contents = file_get_contents($source);
            $checksum = hash('sha256', $contents);
            $path = 'favicons/'.$checksum.'.'.$definition['extension'];
            if (! $disk->exists($path)) $disk->put($path, $contents);
            $slots[$slot] = ['path' => $path, 'checksum' => $checksum, 'bytes' => strlen($contents)];
            $changed = true;
        }
        if ($changed || ! Setting::query()->where('key', self::SETTINGS_KEY)->exists()) {
            Setting::updateOrCreate(['key' => self::SETTINGS_KEY], ['group' => 'general', 'value' => ['slots' => $slots]]);
            $this->forget();
        }
        return $slots;
    }

    public function url(string $slot): string
    {
        $value = $this->values()[$slot] ?? abort(404);
        return route('favicons.show', ['slot' => $slot, 'version' => $value['checksum']]);
    }

    public function manifestUrl(): string
    {
        return route('favicons.manifest', ['v' => hash('sha256', collect($this->values())->pluck('checksum')->join(':'))]);
    }

    public function bytes(string $slot): string
    {
        $value = $this->values()[$slot] ?? abort(404);
        return $value['custom'] ? Storage::disk('public')->get($value['path']) : file_get_contents($value['path']);
    }

    /** Replaces all six artefacts from one genuine 512px PNG after preparation succeeds. */
    public function replaceSiteIcon(string $draftPath): void
    {
        $disk = Storage::disk('public');
        if (! str_starts_with($draftPath, 'favicon-drafts/') || ! $disk->exists($draftPath)) {
            throw ValidationException::withMessages(['icon' => 'Le fichier à enregistrer est introuvable.']);
        }
        $original = $disk->get($draftPath);
        $this->validateSourcePng($original);
        try {
            $files = [
                'android_512' => $original,
                'tab_16' => $this->resizePng($original, 16),
                'tab_32' => $this->resizePng($original, 32),
                'apple_touch' => $this->resizePng($original, 180),
                'android_192' => $this->resizePng($original, 192),
            ];
            $files['ico'] = $this->buildIco([16 => $files['tab_16'], 32 => $files['tab_32'], 48 => $this->resizePng($original, 48)]);
        } catch (\Throwable $exception) {
            report($exception);
            throw ValidationException::withMessages(['icon' => 'La génération des icônes a échoué. Les icônes actives sont conservées.']);
        }
        $slots = [];
        foreach ($files as $slot => $contents) {
            $definition = self::SLOTS[$slot];
            $checksum = hash('sha256', $contents);
            $path = 'favicons/'.$checksum.'.'.$definition['extension'];
            if (! $disk->exists($path)) $disk->put($path, $contents);
            $slots[$slot] = ['path' => $path, 'checksum' => $checksum, 'bytes' => strlen($contents)];
        }
        try {
            DB::transaction(function () use ($slots): void {
                Setting::updateOrCreate(['key' => self::SETTINGS_KEY], ['group' => 'general', 'value' => ['slots' => $slots]]);
                $this->syncPublicIco($slots);
            });
        } catch (\Throwable $exception) {
            $this->forget();
            throw $exception;
        }
        $disk->delete($draftPath);
        $this->forget();
    }

    public function forget(): void { Cache::forget(self::CACHE_KEY); }

    /** Synchronises the physical ICO for Apache configurations bypassing Laravel. */
    public function syncPublicIco(?array $slots = null): void
    {
        if ($slots === null) {
            $settings = (array) (Setting::query()->where('key', self::SETTINGS_KEY)->value('value') ?? []);
            $slots = (array) ($settings['slots'] ?? []);
        }
        $custom = (array) ($slots['ico'] ?? []);
        $contents = isset($custom['path']) && Storage::disk('public')->exists($custom['path']) ? Storage::disk('public')->get($custom['path']) : file_get_contents(public_path('images/favicons/favicon.ico'));
        $target = $this->publicIcoPath();
        $temporary = tempnam(dirname($target), 'favicon-');
        if ($temporary === false || file_put_contents($temporary, $contents) === false || ! chmod($temporary, 0644) || ! rename($temporary, $target)) {
            if ($temporary !== false && file_exists($temporary)) @unlink($temporary);
            throw new \RuntimeException('Impossible de synchroniser le favicon ICO public.');
        }
    }

    private function publicIcoPath(): string { return config('favicons.public_ico_path', public_path('favicon.ico')); }

    private function validateSourcePng(string $contents): void
    {
        $info = @getimagesizefromstring($contents);
        if (strlen($contents) === 0 || strlen($contents) > 2 * 1024 * 1024) throw ValidationException::withMessages(['icon' => 'Le PNG est vide ou dépasse la limite de 2 Mo.']);
        if ($info === false || $info[2] !== IMAGETYPE_PNG || $info[0] !== 512 || $info[1] !== 512) throw ValidationException::withMessages(['icon' => 'L’icône doit être un PNG carré de 512 × 512 pixels.']);
        if (! function_exists('imagecreatefromstring')) throw ValidationException::withMessages(['icon' => 'La génération d’icônes PNG n’est pas disponible sur le serveur.']);
    }

    private function resizePng(string $sourceBytes, int $size): string
    {
        $source = imagecreatefromstring($sourceBytes);
        if ($source === false) throw new \RuntimeException('PNG source illisible.');
        $destination = imagecreatetruecolor($size, $size);
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
        $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
        imagefilledrectangle($destination, 0, 0, $size, $size, $transparent);
        imagecopyresampled($destination, $source, 0, 0, 0, 0, $size, $size, 512, 512);
        ob_start(); imagepng($destination); $contents = ob_get_clean();
        imagedestroy($destination); imagedestroy($source);
        if (! is_string($contents)) throw new \RuntimeException('PNG dérivé invalide.');
        return $contents;
    }

    /** @param array<int, string> $pngs */
    private function buildIco(array $pngs): string
    {
        $directory = ''; $images = ''; $offset = 6 + (16 * count($pngs));
        foreach ($pngs as $size => $contents) {
            $directory .= pack('CCCCvvVV', $size === 256 ? 0 : $size, $size === 256 ? 0 : $size, 0, 0, 1, 32, strlen($contents), $offset);
            $images .= $contents; $offset += strlen($contents);
        }
        return pack('vvv', 0, 1, count($pngs)).$directory.$images;
    }
}
