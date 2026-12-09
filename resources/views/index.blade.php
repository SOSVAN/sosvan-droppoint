<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- DEV -->
    <meta name="verify-paysera" content="7b85f3d96a56311148b54b8956e9a222">
    <!-- PROD -->
    <!-- <meta name="verify-paysera" content="588d605bec6ffc18f00dded748cd7a55"> -->

    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
        crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <title>Sosvan</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @laravelPWA
    <!-- Web Application Manifest -->
    <link rel="manifest" href="{{ asset('mix-manifest.json') }}">
    <!-- Chrome for Android theme color -->
    <meta name="theme-color" content="#000000">

    <!-- Add to homescreen for Chrome on Android -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Sosvan">
    <link rel="icon" sizes="512x512" href="{{ asset('/images/icons/icon-512x512.png') }}">

    <!-- Add to homescreen for Safari on iOS -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="PWA">
    <link rel="apple-touch-icon" href="{{ secure_asset('/images/icons/icon-512x512.png') }}">

    <link href="{{ asset('/images/icons/splash-640x1136.png') }}"
        media="(device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-750x1334.png') }}"
        media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-1242x2208.png') }}"
        media="(device-width: 621px) and (device-height: 1104px) and (-webkit-device-pixel-ratio: 3)"
        rel="apple-touch-startup-image" />
    <link href="{{ secure_asset('/images/icons/splash-1125x2436.png') }}"
        media="(device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-828x1792.png') }}"
        media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-1242x2688.png') }}"
        media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 3)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-1536x2048.png') }}"
        media="(device-width: 768px) and (device-height: 1024px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-1668x2224.png') }}"
        media="(device-width: 834px) and (device-height: 1112px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-1668x2388.png') }}"
        media="(device-width: 834px) and (device-height: 1194px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />
    <link href="{{ asset('/images/icons/splash-2048x2732.png') }}"
        media="(device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image" />

    <!-- Tile for Win8 -->
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ assert('/images/icons/icon-512x512.png') }}">


</head>

<body style="margin:0;padding:0">
    <div id="app">
    </div>
    @php
        $appJsPath = public_path('js/app.js');
        $appJsUrl = mix('js/app.js');
        $appJsVersion = file_exists($appJsPath) ? filemtime($appJsPath) : time();
        $appJsSeparator = str_contains($appJsUrl, '?') ? '&' : '?';
    @endphp
    <script src="{{ $appJsUrl }}{{ $appJsSeparator }}v={{ $appJsVersion }}"></script>
    <script src="{{ asset('js/enable-push.js') }}"></script>
    <!-- Need change google api key to owner key -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCU397VGJl3xJIPQyGIHLZHYFinsdgUWSM&libraries=places">
    </script>
    <script src="https://js.stripe.com/v3/" defer></script>
    @if(app()->environment(['production', 'prod']))
        <link rel="stylesheet" href="/css/sosvan-meta-pixel.css?v=2">
        <script src="/js/sosvan-meta-pixel.js?v=3" defer></script>
    @endif
</body>

</html>
