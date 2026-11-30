<?php

namespace Tests\Feature;

use App\Services\FaviconSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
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

    public function test_a_single_custom_icon_is_versioned_without_changing_the_other_active_icons_and_can_be_reset(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $before = $service->values();

        $contents = file_get_contents(public_path('images/favicons/favicon-16x16.png'));
        Storage::disk('public')->put('favicon-drafts/replacement.png', $contents);
        $service->save(['tab_16' => 'favicon-drafts/replacement.png'], []);

        $custom = $service->values();
        $this->assertTrue($custom['tab_16']['custom']);
        $this->assertNotSame($before['tab_16']['path'], $custom['tab_16']['path']);
        $this->assertSame($before['tab_32']['checksum'], $custom['tab_32']['checksum']);
        $response = $this->get($service->url('tab_16'))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertTrue($response->headers->hasCacheControlDirective('public'));
        $this->assertTrue($response->headers->hasCacheControlDirective('immutable'));
        $this->assertSame('31536000', $response->headers->getCacheControlDirective('max-age'));

        $service->save([], ['tab_16' => true]);

        $restored = $service->values();
        $this->assertFalse($restored['tab_16']['custom']);
        $this->assertSame($before['tab_16']['checksum'], $restored['tab_16']['checksum']);
    }

    public function test_active_ico_is_synchronized_to_the_physical_public_path_for_servers_that_bypass_laravel_for_ico_files(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $contents = file_get_contents(public_path('images/favicons/favicon.ico'));
        Storage::disk('public')->put('favicon-drafts/replacement.ico', $contents);

        $service->save(['ico' => 'favicon-drafts/replacement.ico'], []);

        $this->assertSame($contents, file_get_contents(public_path('favicon.ico')));
        $service->save([], ['ico' => true]);
        $this->assertSame($contents, file_get_contents(public_path('favicon.ico')));
    }

    public function test_wrong_png_dimensions_are_rejected_before_the_active_configuration_changes(): void
    {
        Storage::fake('public');
        $service = app(FaviconSettings::class);
        $before = $service->values()['android_192']['checksum'];
        Storage::disk('public')->put('favicon-drafts/wrong-size.png', file_get_contents(public_path('images/favicons/favicon-16x16.png')));

        try {
            $service->save(['android_192' => 'favicon-drafts/wrong-size.png'], []);
            $this->fail('Expected favicon validation to reject the wrong dimensions.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('192 × 192', $exception->errors()['data.favicons.android_192'][0]);
        }

        $this->assertSame($before, $service->values()['android_192']['checksum']);
        $this->assertDatabaseMissing('settings', ['key' => FaviconSettings::SETTINGS_KEY]);
    }
}
