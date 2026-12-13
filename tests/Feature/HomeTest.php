<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function test_shows_the_search_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('sneaky-routes')
            ->assertSee(trans('app.search.heading'));
    }
}
