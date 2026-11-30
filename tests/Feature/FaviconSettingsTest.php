<?php

namespace Tests\Feature;

use App\Filament\Pages\SettingsPage;
use App\Models\Setting;
use App\Models\User;
use App\Services\FaviconSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class FaviconSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_head_includes_versioned_tab_icons_and_a_stable_512px_discovery_icon(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('rel="icon"', false)
            ->assertSee('sizes="16x16"', false)
            ->assertSee('sizes="32x32"', false)
            ->assertSee('sizes="512x512"', false)
            ->assertSee('site-icon.png', false)
            ->assertSee('rel="apple-touch-icon"', false)
            ->assertSee('sizes="180x180"', false)
            ->assertSee('rel="manifest"', false);

        $this->get('/site-icon.png')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/favicon.ico')->assertOk()->assertHeader('Content-Type', 'image/x-icon');
        $manifest = $this->get('/site.webmanifest')->assertOk()->assertHeader('Content-Type', 'application/manifest+json; charset=UTF-8');
        $manifest->assertSee('"purpose":"any"', false)->assertSee('"sizes":"192x192"', false)->assertSee('"sizes":"512x512"', false);
    }

    public function test_active_files_are_initialized_once_in_persistent_storage_without_changing_any_bytes(): void
    {
        Storage::fake('public');
        $this->useTestIcoPath();
        $service = app(FaviconSettings::class);
        $before = $service->values();
        $slots = $service->ensurePersistentDefaults();
        $after = $service->values();

        $this->assertCount(6, $slots);
        $this->assertSame($before['tab_16']['checksum'], $after['tab_16']['checksum']);
        $this->assertSame($before['android_512']['checksum'], $after['android_512']['checksum']);
        $this->assertTrue($after['tab_16']['custom']);
        $this->assertTrue(Storage::disk('public')->exists($slots['tab_16']['path']));
        $this->assertDatabaseHas('settings', ['key' => FaviconSettings::SETTINGS_KEY]);
        $this->assertSame($slots, $service->ensurePersistentDefaults());
    }

    public function test_one_512px_png_is_preserved_and_generates_all_active_formats_together_in_isolation(): void
    {
        Storage::fake('public');
        $this->useTestIcoPath();
        $service = app(FaviconSettings::class);
        $service->ensurePersistentDefaults();
        $original = file_get_contents(public_path('images/favicons/android-chrome-512x512.png'));
        Storage::disk('public')->put('favicon-drafts/site-icon.png', $original);

        $service->replaceSiteIcon('favicon-drafts/site-icon.png');

        $slots = Setting::where('key', FaviconSettings::SETTINGS_KEY)->value('value')['slots'];
        $this->assertCount(6, $slots);
        $this->assertSame($original, Storage::disk('public')->get($slots['android_512']['path']));
        foreach (['tab_16' => 16, 'tab_32' => 32, 'apple_touch' => 180, 'android_192' => 192] as $slot => $size) {
            $info = getimagesizefromstring(Storage::disk('public')->get($slots[$slot]['path']));
            $this->assertSame([$size, $size], [$info[0], $info[1]]);
        }
        $this->assertSame(Storage::disk('public')->get($slots['ico']['path']), file_get_contents(config('favicons.public_ico_path')));
        $this->assertFalse(Storage::disk('public')->exists('favicon-drafts/site-icon.png'));
    }

    public function test_wrong_source_dimensions_are_rejected_without_changing_active_files(): void
    {
        Storage::fake('public');
        $this->useTestIcoPath();
        $service = app(FaviconSettings::class);
        $before = $service->ensurePersistentDefaults();
        Storage::disk('public')->put('favicon-drafts/wrong-size.png', file_get_contents(public_path('images/favicons/android-chrome-192x192.png')));

        try {
            $service->replaceSiteIcon('favicon-drafts/wrong-size.png');
            $this->fail('Expected source validation to reject a non-512px PNG.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('512', $exception->errors()['icon'][0]);
        }

        $this->assertSame($before, Setting::where('key', FaviconSettings::SETTINGS_KEY)->value('value')['slots']);
    }

    public function test_settings_page_shows_only_the_single_site_icon_control(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(SettingsPage::class)
            ->assertSee('Icône du site')
            ->assertSee('Changer l’icône')
            ->assertDontSee('Voir les 6 fichiers')
            ->assertDontSee('Importer des icônes');
    }

    private function useTestIcoPath(): void
    {
        $path = storage_path('framework/testing/favicon.ico');
        if (! is_dir(dirname($path))) mkdir(dirname($path), 0777, true);
        file_put_contents($path, file_get_contents(public_path('images/favicons/favicon.ico')));
        config(['favicons.public_ico_path' => $path]);
    }
}
