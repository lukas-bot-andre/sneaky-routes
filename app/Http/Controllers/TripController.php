<?php

namespace App\Http\Controllers;

use App\Support\Format;
use DateTimeImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Sneakyx\MotisLaravelClient\Facades\Motis;
use Sneakyx\MotisPhpClient\Exception\MotisApiException;
use Sneakyx\MotisPhpClient\Exception\MotisNetworkException;
use Sneakyx\MotisPhpClient\MotisClient;
use Sneakyx\MotisPhpClient\Model\Itinerary;
use Sneakyx\MotisPhpClient\Model\Leg;
use Throwable;

class TripController extends Controller
{
    public function search(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'from' => ['required', 'string', 'max:200'],
            'to' => ['required', 'string', 'max:200'],
            'from_stop_id' => ['nullable', 'string', 'max:200'],
            'to_stop_id' => ['nullable', 'string', 'max:200'],
            'from_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'from_lon' => ['nullable', 'numeric', 'between:-180,180'],
            'to_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'to_lon' => ['nullable', 'numeric', 'between:-180,180'],
            'when' => ['nullable', 'date'],
            'arrive_by' => ['nullable', 'in:0,1,true'],
        ]);

        $fromPlace = $this->resolvePlace($validated, 'from');
        $toPlace = $this->resolvePlace($validated, 'to');

        if ($fromPlace === null || $toPlace === null) {
            return redirect()
                ->route('search')
                ->with('trip_error', trans('app.trip.errors.missing_position'));
        }

        $time = (isset($validated['when']) && $validated['when'] !== '')
            ? new DateTimeImmutable($validated['when'])
            : new DateTimeImmutable('now');

        try {
            $response = Motis::client()->plan(
                $fromPlace,
                $toPlace,
                $time,
                (bool) ($validated['arrive_by'] ?? false),
            );
        } catch (MotisApiException|MotisNetworkException $exception) {
            report($exception);

            return redirect()
                ->route('search')
                ->withInput()
                ->with('trip_error', trans('app.trip.errors.api'));
        }

        $itineraries = array_values(array_merge(
            $response->getItineraries() ?? [],
            $response->getDirect() ?? [],
        ));

        usort($itineraries, function (Itinerary $a, Itinerary $b): int {
            return Format::timestamp($a->getStartTime()) <=> Format::timestamp($b->getStartTime());
        });

        return view('trip.results', [
            'itineraries' => $itineraries,
            'from' => $validated['from'],
            'to' => $validated['to'],
            'when' => $time,
            'arriveBy' => (bool) ($validated['arrive_by'] ?? false),
            'mapData' => $this->mapData($itineraries),
        ]);
    }

    /**
     * Resolves a form endpoint into a MOTIS place string: stop id wins,
     * otherwise the selected coordinates, otherwise nothing.
     *
     * @param  array<string, mixed>  $validated
     */
    private function resolvePlace(array $validated, string $key): ?string
    {
        if (isset($validated[$key.'_stop_id']) && $validated[$key.'_stop_id'] !== '') {
            return (string) $validated[$key.'_stop_id'];
        }

        if (isset($validated[$key.'_lat'], $validated[$key.'_lon'])) {
            return MotisClient::coordinate(
                (float) $validated[$key.'_lat'],
                (float) $validated[$key.'_lon'],
            );
        }

        return null;
    }

    /**
     * @param  list<Itinerary>  $itineraries
     * @return list<array{legs: list<array<string, mixed>>}>
     */
    private function mapData(array $itineraries): array
    {
        $data = [];

        foreach ($itineraries as $itinerary) {
            $legs = [];

            foreach ($itinerary->getLegs() ?? [] as $leg) {
                /** @var Leg $leg */
                $legs[] = [
                    'mode' => $leg->getMode(),
                    'points' => $leg->getLegGeometry()?->getPoints(),
                    'color' => $leg->getRouteColor(),
                    'from' => [$leg->getFrom()?->getLat(), $leg->getFrom()?->getLon()],
                    'to' => [$leg->getTo()?->getLat(), $leg->getTo()?->getLon()],
                ];
            }

            $data[] = ['legs' => $legs];
        }

        return $data;
    }
}
