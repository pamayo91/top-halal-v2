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

    public function test_default_pack_is_declared_once_in_the_shared_public_head_and_served_with_correct_types(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('rel="icon"', false)
            ->assertSee('sizes="16x16"', false)
            ->assertSee('sizes="32x32"', false)
            ->assertSee('rel="apple-touch-icon"', false)
            ->assertSee('sizes="180x180"', false)
            ->assertSee('rel="manifest"', false);

        $this->get('/favicon.ico')->assertOk()->assertHeader('Content-Type', 'image/x-icon');
        $manifest = $this->get('/site.webmanifest')->assertOk()->assertHeader('Content-Type', 'application/manifest+json; charset=UTF-8');
        $manifest->assertSee('"purpose":"any"', false)->assertSee('"sizes":"192x192"', false)->assertSee('"sizes":"512x512"', false);
    }

    public function test_active_files_are_initialized_once_in_persistent_storage_without_changing_any_bytes(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $before = $service->values();

        $slots = $service->ensurePersistentDefaults();
        $after = $service->values();

        $this->assertCount(6, $slots);
        $this->assertSame($before['tab_16']['checksum'], $after['tab_16']['checksum']);
        $this->assertSame($before['tab_32']['checksum'], $after['tab_32']['checksum']);
        $this->assertTrue($after['tab_16']['custom']);
        $this->assertTrue(Storage::disk('public')->exists($slots['tab_16']['path']));
        $this->assertDatabaseHas('settings', ['key' => FaviconSettings::SETTINGS_KEY]);

        $second = $service->ensurePersistentDefaults();
        $this->assertSame($slots, $second);
    }

    public function test_importing_one_icon_preserves_the_other_five_persistent_references(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $before = $service->ensurePersistentDefaults();
        Storage::disk('public')->put('favicon-drafts/replacement.png', file_get_contents(public_path('images/favicons/favicon-32x32.png')));

        $service->import(['favicon-drafts/replacement.png']);

        $stored = Setting::where('key', FaviconSettings::SETTINGS_KEY)->value('value')['slots'];
        $this->assertSame($before['tab_16'], $stored['tab_16']);
        $this->assertSame($before['android_512'], $stored['android_512']);
        $this->assertSame($before['tab_32']['checksum'], $stored['tab_32']['checksum']);
    }

    public function test_active_ico_is_synchronized_to_the_physical_public_path_for_servers_that_bypass_laravel_for_ico_files(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $contents = file_get_contents(public_path('images/favicons/favicon.ico'));
        Storage::disk('public')->put('favicon-drafts/replacement.ico', $contents);

        $service->save(['ico' => 'favicon-drafts/replacement.ico'], []);

        $this->assertSame($contents, file_get_contents(public_path('favicon.ico')));
    }

    public function test_wrong_png_dimensions_are_rejected_before_the_active_configuration_changes(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $before = $service->values()['android_192']['checksum'];
        $wrongSize = file_get_contents(public_path('images/favicons/favicon-16x16.png'));
        $wrongSize[19] = chr(17); // PNG IHDR width: 17 × 16, which has no favicon slot.
        Storage::disk('public')->put('favicon-drafts/wrong-size.png', $wrongSize);

        try {
            $service->import(['favicon-drafts/wrong-size.png']);
            $this->fail('Expected favicon validation to reject the wrong dimensions.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('aucune icône', $exception->errors()['files'][0]);
        }

        $this->assertSame($before, $service->values()['android_192']['checksum']);
        $this->assertDatabaseMissing('settings', ['key' => FaviconSettings::SETTINGS_KEY]);
    }

    public function test_settings_page_shows_one_compact_favicon_import_surface(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(SettingsPage::class)
            ->assertSee('Top Halal')
            ->assertSee('Voir les 6 fichiers')
            ->assertSee('Importer des icônes')
            ->assertDontSee('Rétablir le visuel du pack officiel');
    }
}
