{{--
    Full-screen web view hosting the existing Blade application. The "php"
    attribute makes the embedded PHP runtime serve the request, so the app
    works offline-first; NATIVEPHP_START_URL points the native shell at
    this screen.
--}}
<webview php src="/" fullscreen />
