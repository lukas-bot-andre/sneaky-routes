<?php

namespace App\Http\Controllers;

use Closure;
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
            'motis_base_url' => [
                'nullable',
                'url',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && $value !== '' && ! $this->isAllowedBaseUrl($value)) {
                        $fail(trans('app.settings.base_url_blocked'));
                    }
                },
            ],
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
     * SSRF guard: the base URL is user-controlled input used for outbound
     * requests, so only public http(s) endpoints are accepted by default.
     * Private addresses can be allowed explicitly for local MOTIS instances
     * via config('sneakyroutes.allow_private_motis_base_urls').
     *
     * The check works on the literal host; hostnames resolving to private
     * addresses (DNS rebinding) are out of scope — do not expose the
     * settings page to untrusted users without additional network controls.
     */
    private function isAllowedBaseUrl(string $baseUrl): bool
    {
        $scheme = strtolower((string) parse_url($baseUrl, PHP_URL_SCHEME));

        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        if (config('sneakyroutes.allow_private_motis_base_urls')) {
            return true;
        }

        $host = trim(strtolower((string) parse_url($baseUrl, PHP_URL_HOST)), '[]');

        if ($host === '') {
            return false;
        }

        $blockedHosts = [
            'localhost',
            'localhost.localdomain',
            'metadata.google.internal',
            'metadata.goog',
        ];

        if (in_array($host, $blockedHosts, true)) {
            return false;
        }

        if (preg_match('/(^|\.)(local|internal|home\.arpa|localdomain)$/', $host) === 1) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            $flags = FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;

            return filter_var($host, FILTER_VALIDATE_IP, $flags) !== false;
        }

        return true;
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
