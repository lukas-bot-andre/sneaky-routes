<?php

use App\Native\Screens\WebViewScreen;
use Illuminate\Support\Facades\Route;

/*
 * Native screens for the NativePHP mobile builds (docs/nativephp.md).
 * NativePHP only loads this file on device, in tests and inside native:*
 * commands - a plain web deployment never registers these routes, and
 * route caching stays safe.
 */

Route::native('/home', WebViewScreen::class);
