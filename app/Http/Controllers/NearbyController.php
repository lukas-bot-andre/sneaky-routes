<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Sneakyx\MotisLaravelClient\Facades\Motis;
use Sneakyx\MotisPhpClient\Exception\MotisApiException;
use Sneakyx\MotisPhpClient\Exception\MotisNetworkException;
use Sneakyx\MotisPhpClient\MotisClient;

class NearbyController extends Controller
{
    public function show(Request $request): View
    {
        $validated = $request->validate([
            'lat' => ['sometimes', 'required', 'numeric', 'between:-90,90'],
            'lon' => ['sometimes', 'required', 'numeric', 'between:-180,180'],
        ]);

        if (! array_key_exists('lat', $validated) || ! array_key_exists('lon', $validated)) {
            return view('nearby.index');
        }

        $stops = [];
        $error = null;

        try {
            $stops = Motis::client()->reverseGeocode(
                MotisClient::coordinate((float) $validated['lat'], (float) $validated['lon']),
                type: ['STOP'],
                numResults: 30,
            );
        } catch (MotisApiException|MotisNetworkException $exception) {
            report($exception);
            $error = trans('app.nearby.errors.api');
        }

        return view('nearby.index', [
            'lat' => (float) $validated['lat'],
            'lon' => (float) $validated['lon'],
            'stops' => $stops,
            'error' => $error,
        ]);
    }
}
