<?php

namespace Tests\Feature;

use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class DeparturesTest extends TestCase
{
    public function test_lists_departures_from_the_api(): void
    {
        $this->fakeMotis([$this->fixtureResponse('fx-stoptimes.json')]);

        $this->get('/departures/de-DELFI_de:11000:900100003:1?name=S%2BU%20Alexanderplatz')
            ->assertOk()
            ->assertViewHas('stopTimes')
            ->assertSee('U5')
            ->assertSee('U Hönow (Berlin)');
    }

    public function test_shows_an_error_when_the_api_fails(): void
    {
        $this->fakeMotis([new Response(500, ['Content-Type' => 'application/json'], '{}')]);

        $this->get('/departures/some-stop?name=Test')
            ->assertOk()
            ->assertSee(trans('app.departures.errors.api'));
    }
}
