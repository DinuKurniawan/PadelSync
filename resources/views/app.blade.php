<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="referrer" content="no-referrer">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/images/brand/icons/favicon.ico" sizes="any">
        <link rel="icon" href="/images/brand/icons/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/images/brand/icons/apple-touch-icon.png">
        <link rel="manifest" href="/images/brand/icons/site.webmanifest">
        <meta name="theme-color" content="#0A192F">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-serif:400,400i|inter:400,500,600,700|jetbrains-mono:400,500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
