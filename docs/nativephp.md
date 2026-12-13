# NativePHP mobile build (Android)

sneaky-routes ships as an Android app via [NativePHP for Mobile](https://nativephp.com/docs/mobile/4/)
v4 (package `nativephp/mobile`, free and open source). The app embeds the full
Laravel runtime plus a bundled copy of this codebase, so it runs completely
on-device and keeps working offline for cached views (the PWA service worker
is not used inside the native web view).

## Architecture

NativePHP for Mobile v4 renders native UI ("SuperNative"/EDGE components) by
default. sneaky-routes deliberately uses the officially supported web view
path instead: the existing Blade application is the product, and it stays the
same artifact for the web deployment, the PWA and the Android app.

- `routes/mobile.php` registers a single native screen at `/home`.
- `App\Native\Screens\WebViewScreen` renders `resources/views/native/webview-screen.blade.php`,
  which mounts `<webview php src="/" fullscreen />`: the embedded PHP runtime
  serves the regular web routes inside a full-screen web view.
- `NATIVEPHP_START_URL=/home` (`.env.example`) points the native shell at that screen.
- `routes/mobile.php` is only loaded on device, in tests and inside `native:*`
  commands, so a plain web deployment never registers the route.

The MOTIS server stays configurable in the packaged app: the settings page
(session-based `MOTIS_BASE_URL` override) works unchanged inside the web view.

## Geolocation permissions

The local plugin `plugins/sneakyroutes-mobile` (composer package
`sneakyroutes/mobile-permissions`, type `nativephp-plugin`) declares the
location permissions for the packaged app:

- Android: `ACCESS_COARSE_LOCATION`, `ACCESS_FINE_LOCATION`
- iOS: `NSLocationWhenInUseUsageDescription`

NativePHP merges plugin manifests into the generated `AndroidManifest.xml`
and `Info.plist` at build time. The plugin is registered in
`App\Providers\NativeServiceProvider::plugins()`; without that allowlist entry
it would be ignored (that allowlist is a NativePHP security feature).

Inside the packaged app the "use my location" button currently falls back to
manual coordinate entry: the Android web view shipped by NativePHP does not
implement the web-view geolocation prompt, and the browser Geolocation API
therefore never receives permission. The declared manifest permissions are
still required groundwork: any future location bridge (a plugin providing the
native side, e.g. the official `nativephp/mobile-geolocation` plugin) needs
them and can light the feature up without repackaging. In a normal browser or
the installed PWA, browser geolocation works as before.

## Build locally

Prerequisites: PHP 8.3+, Composer, Node 20+, Android Studio (or the Android
SDK with build-tools 36.0.0, platform 36 and NDK 27.0.12077973), JDK 17.

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan native:install android   # generates nativephp/ (git-ignored, ephemeral)
php artisan native:run android       # build + install on a device/emulator
```

Useful settings before `native:install`:

```bash
NATIVEPHP_APP_ID=de.sneakyx.sneakyroutes   # Play Store package name
NATIVEPHP_APP_VERSION=DEBUG                 # always pick up the latest code
NATIVEPHP_START_URL=/home
# On-device runtime should not depend on the database:
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

For a distributable APK:

```bash
php artisan native:package android --keystore=/path/to/keystore \
  --keystore-password=... --key-alias=... --key-password=...
```

The `nativephp/` directory is generated and disposable: never edit it by hand
and never commit it; `native:install --force` rebuilds it.

## CI APK build

`.github/workflows/android.yml` builds a signed **debug APK** on every `v*` tag
and via manual dispatch (`Actions -> Android APK -> Run workflow`), using only
first-party setup actions (no third-party build action in the supply chain).
The APK is signed with a throwaway keystore generated on the runner: install it
for testing, but do not distribute it as an update over an existing
installation. Play Store releases need your own keystore via the
`ANDROID_KEYSTORE_*` environment variables documented in NativePHP's
`native:package` command.

## Security notes

- The APK bundles the PHP source of the app (that is how NativePHP works);
  NativePHP's `cleanup_env_keys` strips well-known secret keys from the
  bundled `.env`. Do not put real secrets in `.env` for a mobile build; the
  app needs none (it has no API keys and talks to a public MOTIS server).
- The session/config/queue drivers are switched to `file`/`sync` for the
  packaged app so it never needs a database on device.
- The debug APK is a debug artifact: it is built with `APP_DEBUG=false`, but
  a release build for distribution should additionally enable R8 shrinking
  (`NATIVEPHP_ANDROID_MINIFY_ENABLED=true`) and be signed with your own key.
