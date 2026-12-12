<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Sneakyx\MotisLaravelClient\Facades\Motis;
use Sneakyx\MotisPhpClient\Exception\MotisApiException;
use Sneakyx\MotisPhpClient\Exception\MotisNetworkException;

class SettingsController extends Controller
{
    public function edit(): View
    {
        [$healthy, $realtime, $gbfs] = $this->health();

        return view('settings.index', [
            'baseUrl' => (string) config('motis.base_url'),
            'configuredBaseUrl' => (string) config('motis.base_url'),
            'hasOverride' => session()->has('motis_base_url'),
            'healthy' => $healthy,
            'realtime' => $realtime,
            'gbfs' => $gbfs,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'motis_base_url' => ['nullable', 'url', 'max:255'],
        ]);

        $baseUrl = trim((string) ($validated['motis_base_url'] ?? ''));

        if ($baseUrl === '') {
            $request->session()->forget('motis_base_url');
        } else {
            $request->session()->put('motis_base_url', rtrim($baseUrl, '/'));
        }

        return redirect()
            ->route('settings.edit')
            ->with('status', trans('app.settings.saved'));
    }

    /**
     * @return array{0: bool, 1: bool|null, 2: bool|null}
     */
    private function health(): array
    {
        try {
            $health = Motis::health();

            return [true, $health->getRt(), $health->getGbfs()];
        } catch (MotisApiException|MotisNetworkException) {
            return [false, null, null];
        }
    }
}
