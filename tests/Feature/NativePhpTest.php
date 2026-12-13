<?php

namespace Tests\Feature;

use App\Native\Screens\WebViewScreen;
use Illuminate\Support\Facades\Route;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Plugins\PluginRegistry;
use Tests\TestCase;

class NativePhpTest extends TestCase
{
    public function test_webview_screen_is_a_native_component(): void
    {
        $this->assertInstanceOf(NativeComponent::class, new WebViewScreen);
    }

    public function test_webview_screen_renders_the_webview_blade(): void
    {
        $view = (new WebViewScreen)->render();

        $this->assertSame('native.webview-screen', $view->getName());
        $this->assertFileExists($view->getPath());
    }

    public function test_webview_blade_hosts_the_web_app_fullscreen(): void
    {
        $blade = file_get_contents(resource_path('views/native/webview-screen.blade.php'));

        $this->assertStringContainsString('<webview php src="/" fullscreen />', $blade);
    }

    public function test_native_home_route_is_registered(): void
    {
        $route = collect(Route::getRoutes())->first(
            fn ($route) => in_array('GET', $route->methods(), true) && $route->uri() === 'home'
        );

        $this->assertNotNull(
            $route,
            'The native /home route from routes/mobile.php is not registered.'
        );
    }

    public function test_geolocation_permissions_plugin_is_discovered_and_allowed(): void
    {
        $plugins = app(PluginRegistry::class)->all();

        $this->assertTrue(
            collect($plugins)->contains(fn ($plugin) => $plugin->name === 'sneakyroutes/mobile-permissions'),
            'The local geolocation-permissions plugin is not discovered or not allowed in NativeServiceProvider::plugins().'
        );
    }

    public function test_plugin_manifest_declares_geolocation_permissions(): void
    {
        $manifest = json_decode(
            file_get_contents(base_path('plugins/sneakyroutes-mobile/nativephp.json')),
            true
        );

        $this->assertIsArray($manifest);
        $this->assertContains('android.permission.ACCESS_COARSE_LOCATION', $manifest['android']['permissions']);
        $this->assertContains('android.permission.ACCESS_FINE_LOCATION', $manifest['android']['permissions']);
        $this->assertArrayHasKey('NSLocationWhenInUseUsageDescription', $manifest['ios']['info_plist']);
    }

    public function test_plugin_package_declares_the_nativephp_plugin_type(): void
    {
        $package = json_decode(
            file_get_contents(base_path('plugins/sneakyroutes-mobile/composer.json')),
            true
        );

        $this->assertSame('nativephp-plugin', $package['type']);
        $this->assertSame(
            'Sneakyroutes\\MobilePermissions\\MobilePermissionsServiceProvider',
            $package['extra']['laravel']['providers'][0]
        );
    }

    public function test_nativephp_config_supports_all_ui_locales(): void
    {
        $this->assertSame(['en', 'de', 'fr', 'es'], config('nativephp.supported_locales'));
    }

    public function test_env_example_ships_the_native_build_settings(): void
    {
        $env = file_get_contents(base_path('.env.example'));

        $this->assertStringContainsString('NATIVEPHP_APP_ID=de.sneakyx.sneakyroutes', $env);
        $this->assertStringContainsString('NATIVEPHP_START_URL=/home', $env);
    }
}
