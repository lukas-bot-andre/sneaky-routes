<?php

namespace Sneakyroutes\MobilePermissions;

use Illuminate\Support\ServiceProvider;

class MobilePermissionsServiceProvider extends ServiceProvider
{
    /**
     * Manifest-only plugin: it contributes no PHP runtime behaviour of its
     * own. Its nativephp.json manifest declares the Android permissions and
     * the iOS usage description the packaged app needs for location
     * features; NativePHP merges them into the native projects at build
     * time (php artisan native:install / native:package).
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
