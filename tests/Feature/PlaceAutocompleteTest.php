<?php

namespace Tests\Feature;

use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class PlaceAutocompleteTest extends TestCase
{
    public function test_returns_matches_from_the_api(): void
    {
        $this->fakeMotis([$this->fixtureResponse('fx-geocode.json')]);

        $this->get('/places?q=Alexanderplatz')
            ->assertOk()
            ->assertJsonFragment(['name' => 'S+U Alexanderplatz Bhf (Berlin)']);
    }

    public function test_returns_an_empty_list_for_short_queries(): void
    {
        $this->get('/places?q=a')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_returns_an_empty_list_for_overlong_queries(): void
    {
        $this->get('/places?q='.str_repeat('a', 201))
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_returns_an_empty_list_when_the_api_fails(): void
    {
        $this->fakeMotis([new Response(500, ['Content-Type' => 'application/json'], '{}')]);

        $this->get('/places?q=Alexanderplatz')
            ->assertOk()
            ->assertExactJson([]);
    }
}
