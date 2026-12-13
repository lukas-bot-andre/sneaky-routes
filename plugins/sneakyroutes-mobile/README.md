# sneakyroutes/mobile-permissions

A local (path-repository) NativePHP plugin for sneaky-routes. It ships no
native code; its only job is the nativephp.json manifest, which declares
the geolocation permissions for the packaged mobile builds:

- Android: ACCESS_COARSE_LOCATION, ACCESS_FINE_LOCATION
- iOS: NSLocationWhenInUseUsageDescription

NativePHP merges plugin manifests into the generated AndroidManifest.xml
and Info.plist at build time. The plugin must be listed in
App\Providers\NativeServiceProvider::plugins() to be picked up.
