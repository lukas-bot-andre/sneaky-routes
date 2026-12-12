<?php

namespace Tests\Feature;

use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    public function test_shows_settings_with_health_status(): void
    {
        $this->fakeMotis([new Response(200, ['Content-Type' => 'application/json'], '{"rt":true,"gbfs":true}')]);

        $this->get('/settings')
            ->assertOk()
            ->assertSee('https://api.transitous.org')
            ->assertSee(trans('app.settings.healthy'));
    }

    public function test_reports_an_unreachable_server(): void
    {
        $this->fakeMotis([new Response(500, ['Content-Type' => 'application/json'], '{}')]);

        $this->get('/settings')
            ->assertOk()
            ->assertSee(trans('app.settings.unhealthy'));
    }

    public function test_stores_a_base_url_override_in_the_session(): void
    {
        $this->post('/settings', ['motis_base_url' => 'https://motis.example.com'])
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHas('motis_base_url', 'https://motis.example.com')
            ->assertSessionHas('status');
    }

    public function test_an_empty_value_removes_the_override(): void
    {
        $this->withSession(['motis_base_url' => 'https://old.example.com'])
            ->post('/settings', ['motis_base_url' => ''])
            ->assertRedirect(route('settings.edit'))
            ->assertSessionMissing('motis_base_url');
    }

    public function test_rejects_invalid_urls(): void
    {
        $this->post('/settings', ['motis_base_url' => 'not-a-url'])
            ->assertSessionHasErrors('motis_base_url');
    }

    public function test_the_override_is_applied_to_the_config(): void
    {
        $this->withSession(['motis_base_url' => 'https://override.example.com/']);

        $this->get('/settings')
            ->assertOk()
            ->assertSee('https://override.example.com');
    }
}
