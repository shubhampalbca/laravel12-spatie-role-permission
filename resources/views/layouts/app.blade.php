<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Admin Hub') }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/dashboard-custom.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <div id="app" class="d-flex">
        @auth
        @include('layouts.partials.sidebar')
        @endauth

        <div class="main-wrapper d-flex flex-column flex-grow-1 min-vh-100">

            @include('layouts.partials.header')

            <main class="content-area p-4 flex-grow-1">
                @yield('content')
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>
</body>

</html>