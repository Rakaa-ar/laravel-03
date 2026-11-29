<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/login.css'])
</head>
<body>
    <div class="container min-vh-100 d-flex flex-column justify-content-center align-items-center py-5">
        <div class="mb-4 text-center">
            <a href="/" class="text-decoration-none text-dark fw-bold fs-4 text-uppercase" style="letter-spacing: 0.18em;">
                {{ config('app.name', 'ARCHIVE') }}
            </a>
        </div>

        <div class="editorial-card w-100 p-4 p-md-5" style="max-width: 440px;">
            {{ $slot }}
        </div>
    </div>
</body>
</html>