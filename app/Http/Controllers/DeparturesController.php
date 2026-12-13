<?php

namespace App\Http\Controllers;

use DateTimeImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Sneakyx\MotisLaravelClient\Facades\Motis;
use Sneakyx\MotisPhpClient\Exception\MotisApiException;
use Sneakyx\MotisPhpClient\Exception\MotisNetworkException;

class DeparturesController extends Controller
{
    public function show(Request $request, string $stopId): View
    {
        $stopTimes = [];
        $error = null;

        try {
            $response = Motis::client()->stoptimes($stopId, new DateTimeImmutable('now'), n: 30);
            $stopTimes = $response->getStopTimes() ?? [];

            $stopName = (string) $request->query('name', '');
            if ($stopName === '') {
                $stopName = $response->getPlace()?->getName() ?? $stopId;
            }
        } catch (MotisApiException|MotisNetworkException $exception) {
            report($exception);
            $stopName = (string) $request->query('name', $stopId);
            $error = trans('app.departures.errors.api');
        }

        return view('departures.index', [
            'stopId' => $stopId,
            'stopName' => $stopName,
            'stopTimes' => $stopTimes,
            'error' => $error,
        ]);
    }
}
