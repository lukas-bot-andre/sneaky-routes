<?php

namespace App\Native\Screens;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * Native screen that hosts the whole web application inside a full-screen
 * web view. NativePHP for Mobile renders native UI (EDGE components) by
 * default since v4; this screen is the officially supported escape hatch
 * that keeps serving the existing Blade application unchanged.
 */
class WebViewScreen extends NativeComponent
{
    public function render(): View
    {
        return view('native.webview-screen');
    }
}
