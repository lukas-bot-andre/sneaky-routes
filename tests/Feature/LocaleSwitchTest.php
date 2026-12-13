<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    public function test_switches_the_locale_and_stores_it_in_the_session(): void
    {
        $this->get('/locale/de')
            ->assertRedirect(route('search'))
            ->assertSessionHas('locale', 'de');

        $this->assertSame('de', app()->getLocale());
    }

    public function test_rejects_unknown_locales(): void
    {
        $this->get('/locale/xx')->assertNotFound();
    }

    public function test_the_stored_locale_is_used_on_the_next_request(): void
    {
        $this->get('/locale/fr');
        $this->get('/')
            ->assertOk()
            ->assertSee(trans('app.search.heading', [], 'fr'));
    }
}
