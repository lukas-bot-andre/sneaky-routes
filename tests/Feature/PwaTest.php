<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_layout_wires_up_the_pwa(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('manifest.webmanifest', $content);
        $this->assertStringContainsString('name="theme-color"', $content);
        $this->assertStringContainsString('type="module"', $content);
        $this->assertStringContainsString('js/app.js', $content);
    }

    public function test_manifest_is_valid_and_its_icons_exist(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);

        $this->assertIsArray($manifest);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertSame('standalone', $manifest['display']);

        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }
    }

    public function test_service_worker_file_exists_and_references_the_offline_page(): void
    {
        $worker = (string) file_get_contents(public_path('sw.js'));

        $this->assertStringContainsString("'/offline'", $worker);
        $this->assertStringContainsString('tile.openstreetmap.org', $worker);
    }
}
