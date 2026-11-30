<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FaviconSettings
{
    public const SETTINGS_KEY = 'favicons';
    private const CACHE_KEY = 'site.favicons';
    public const SLOTS = [
        'ico' => ['label' => 'Icône de compatibilité', 'usage' => 'Adresse directe /favicon.ico', 'extension' => 'ico', 'mime' => 'image/x-icon', 'width' => null, 'height' => null, 'default' => 'favicon.ico'],
        'tab_16' => ['label' => 'Icône d’onglet 16 × 16', 'usage' => 'Onglets et petites interfaces', 'extension' => 'png', 'mime' => 'image/png', 'width' => 16, 'height' => 16, 'default' => 'favicon-16x16.png'],
        'tab_32' => ['label' => 'Icône d’onglet 32 × 32', 'usage' => 'Onglets et écrans haute densité', 'extension' => 'png', 'mime' => 'image/png', 'width' => 32, 'height' => 32, 'default' => 'favicon-32x32.png'],
        'apple_touch' => ['label' => 'Icône Apple Touch', 'usage' => 'Raccourci iPhone et iPad', 'extension' => 'png', 'mime' => 'image/png', 'width' => 180, 'height' => 180, 'default' => 'apple-touch-icon.png'],
        'android_192' => ['label' => 'Icône Android 192 × 192', 'usage' => 'Manifeste web Android', 'extension' => 'png', 'mime' => 'image/png', 'width' => 192, 'height' => 192, 'default' => 'android-chrome-192x192.png'],
        'android_512' => ['label' => 'Icône Android 512 × 512', 'usage' => 'Manifeste web Android', 'extension' => 'png', 'mime' => 'image/png', 'width' => 512, 'height' => 512, 'default' => 'android-chrome-512x512.png'],
    ];

    /** @return array<string, array{path: string, checksum: string, bytes: int, mime: string, width: ?int, height: ?int, custom: bool}> */
    public function values(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            $stored = (array) (Setting::query()->where('key', self::SETTINGS_KEY)->value('value') ?? []);
            $slots = (array) ($stored['slots'] ?? []);

            return collect(self::SLOTS)->mapWithKeys(function (array $definition, string $slot) use ($slots): array {
                $value = (array) ($slots[$slot] ?? []);
                if (($value['path'] ?? null) && Storage::disk('public')->exists($value['path'])) {
                    return [$slot => [
                        'path' => $value['path'], 'checksum' => $value['checksum'], 'bytes' => (int) $value['bytes'], 'mime' => $definition['mime'],
                        'width' => $definition['width'], 'height' => $definition['height'], 'custom' => true,
                    ]];
                }

                $path = public_path('images/favicons/'.$definition['default']);
                return [$slot => [
                    'path' => $path, 'checksum' => hash_file('sha256', $path), 'bytes' => filesize($path), 'mime' => $definition['mime'],
                    'width' => $definition['width'], 'height' => $definition['height'], 'custom' => false,
                ]];
            })->all();
        });
    }

    public function url(string $slot): string
    {
        $value = $this->values()[$slot] ?? abort(404);
        return route('favicons.show', ['slot' => $slot, 'version' => $value['checksum']]);
    }

    public function manifestUrl(): string
    {
        $versions = collect($this->values())->pluck('checksum')->join(':');
        return route('favicons.manifest', ['v' => hash('sha256', $versions)]);
    }

    public function bytes(string $slot): string
    {
        $value = $this->values()[$slot] ?? abort(404);
        return $value['custom'] ? Storage::disk('public')->get($value['path']) : file_get_contents($value['path']);
    }

    /** @param array<string, ?string> $uploads @param array<string, bool> $resets */
    public function save(array $uploads, array $resets): void
    {
        $current = (array) (Setting::query()->where('key', self::SETTINGS_KEY)->value('value') ?? []);
        $slots = (array) ($current['slots'] ?? []);
        $disk = Storage::disk('public');

        foreach (self::SLOTS as $slot => $definition) {
            if (($resets[$slot] ?? false) === true) {
                unset($slots[$slot]);
                continue;
            }
            $path = $uploads[$slot] ?? null;
            if (! is_string($path) || ! str_starts_with($path, 'favicon-drafts/')) continue;

            $metadata = $this->validateUpload($path, $definition, $slot);
            $destination = 'favicons/'.hash('sha256', $metadata['contents']).'.'.$definition['extension'];
            if (! $disk->exists($destination)) $disk->put($destination, $metadata['contents']);
            $slots[$slot] = ['path' => $destination, 'checksum' => hash('sha256', $metadata['contents']), 'bytes' => strlen($metadata['contents'])];
            $disk->delete($path);
        }

        $this->syncPublicIco($slots);
        Setting::updateOrCreate(['key' => self::SETTINGS_KEY], ['group' => 'general', 'value' => ['slots' => $slots]]);
    }

    public function forget(): void { Cache::forget(self::CACHE_KEY); }

    public function syncPublicIco(?array $slots = null): void
    {
        if ($slots === null) {
            $settings = (array) (Setting::query()->where('key', self::SETTINGS_KEY)->value('value') ?? []);
            $slots = (array) ($settings['slots'] ?? []);
        }
        $custom = (array) ($slots['ico'] ?? []);
        $contents = isset($custom['path']) && Storage::disk('public')->exists($custom['path'])
            ? Storage::disk('public')->get($custom['path'])
            : file_get_contents(public_path('images/favicons/favicon.ico'));

        if (file_put_contents(public_path('favicon.ico'), $contents) === false) {
            throw new \RuntimeException('Impossible de synchroniser le favicon ICO public.');
        }
    }

    /** @return array{contents: string} */
    private function validateUpload(string $path, array $definition, string $slot): array
    {
        $disk = Storage::disk('public');
        $contents = $disk->get($path);
        $size = strlen($contents);
        if ($size === 0 || $size > 524288) $this->invalid($slot, 'Le fichier dépasse la limite de 512 Ko ou est vide.');

        if ($definition['extension'] === 'ico') {
            if (! $this->isValidIco($contents)) $this->invalid($slot, 'Le fichier doit être une véritable icône ICO valide (une ou plusieurs résolutions).');
        } else {
            $info = @getimagesizefromstring($contents);
            if ($info === false || $info[2] !== IMAGETYPE_PNG || $info[0] !== $definition['width'] || $info[1] !== $definition['height']) {
                $this->invalid($slot, "Le PNG doit mesurer exactement {$definition['width']} × {$definition['height']} pixels.");
            }
        }

        return ['contents' => $contents];
    }

    private function isValidIco(string $contents): bool
    {
        if (strlen($contents) < 22) return false;
        $header = unpack('vreserved/vtype/vcount', substr($contents, 0, 6));
        if ($header['reserved'] !== 0 || $header['type'] !== 1 || $header['count'] < 1 || $header['count'] > 64) return false;
        for ($entry = 0; $entry < $header['count']; $entry++) {
            $offset = 6 + ($entry * 16);
            if (strlen($contents) < $offset + 16) return false;
            $directory = unpack('Vbytes/Voffset', substr($contents, $offset + 8, 8));
            if ($directory['bytes'] < 1 || $directory['offset'] < 6 || $directory['offset'] + $directory['bytes'] > strlen($contents)) return false;
            $image = substr($contents, $directory['offset'], min($directory['bytes'], 40));
            $png = str_starts_with($image, "\x89PNG\r\n\x1a\n");
            $dibSize = strlen($image) >= 4 ? unpack('Vsize', substr($image, 0, 4))['size'] : 0;
            if (! $png && $dibSize < 40) return false;
        }
        return true;
    }

    private function invalid(string $slot, string $message): never
    {
        throw ValidationException::withMessages(['data.favicons.'.$slot => self::SLOTS[$slot]['label'].' : '.$message]);
    }
}
