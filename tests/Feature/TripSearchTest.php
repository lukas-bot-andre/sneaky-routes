<?php

namespace Tests\Feature;

use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class TripSearchTest extends TestCase
{
    public function test_shows_itineraries_from_the_api(): void
    {
        $this->fakeMotis([$this->fixtureResponse('fx-plan.json')]);

        $this->get('/trip?from=Alexanderplatz&from_lat=52.5219&from_lon=13.4132&to=Greifswalder%20Strasse&to_lat=52.5395&to_lon=13.4353')
            ->assertOk()
            ->assertViewHas('itineraries')
            ->assertSee('U Eberswalder Str. (Berlin)');
    }

    public function test_supports_stop_ids_as_endpoints(): void
    {
        $this->fakeMotis([$this->fixtureResponse('fx-plan.json')]);

        $this->get('/trip?from=A&from_stop_id=de-DELFI_de:11000:900100003:1&to=B&to_stop_id=de-DELFI_de:11000:900100005:1')
            ->assertOk()
            ->assertViewHas('itineraries');
    }

    public function test_redirects_when_no_position_was_selected(): void
    {
        $this->get('/trip?from=A&to=B')
            ->assertRedirect(route('search'))
            ->assertSessionHas('trip_error');
    }

    public function test_redirects_with_error_when_the_api_fails(): void
    {
        $this->fakeMotis([new Response(500, ['Content-Type' => 'application/json'], '{}')]);

        $this->get('/trip?from=A&from_lat=52.52&from_lon=13.41&to=B&to_lat=52.54&to_lon=13.43')
            ->assertRedirect(route('search'))
            ->assertSessionHas('trip_error');
    }

    public function test_validates_coordinates(): void
    {
        $this->get('/trip?from=A&from_lat=99&from_lon=13.41&to=B&to_lat=52.54&to_lon=13.43')
            ->assertStatus(302)
            ->assertSessionHasErrors('from_lat');
    }
}
