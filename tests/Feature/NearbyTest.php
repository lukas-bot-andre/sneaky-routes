<?php

namespace Tests\Feature;

use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class NearbyTest extends TestCase
{
    public function test_shows_only_the_form_without_parameters(): void
    {
        $this->get('/nearby')
            ->assertOk()
            ->assertViewHas('stops', null);
    }

    public function test_lists_nearby_stops_from_the_api(): void
    {
        $this->fakeMotis([$this->fixtureResponse('fx-rev.json')]);

        $this->get('/nearby?lat=52.5208&lon=13.4132')
            ->assertOk()
            ->assertViewHas('stops')
            ->assertSee('S+U Alexanderplatz Bhf/Grunerstr. (Berlin)');
    }

    public function test_shows_an_error_when_the_api_fails(): void
    {
        $this->fakeMotis([new Response(500, ['Content-Type' => 'application/json'], '{}')]);

        $this->get('/nearby?lat=52.5208&lon=13.4132')
            ->assertOk()
            ->assertSee(trans('app.nearby.errors.api'));
    }

    public function test_validates_partial_coordinates(): void
    {
        $this->get('/nearby?lat=52.52')
            ->assertStatus(302)
            ->assertSessionHasErrors('lon');
    }
}
