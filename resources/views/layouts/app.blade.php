<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Repositório UJC') }}</title>
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.navigation')

    @isset($header)
        <div class="uj-topo">
            <div class="uj-wrap">{{ $header }}</div>
        </div>
    @endisset

    <main class="uj-wrap uj-main">{{ $slot }}</main>

    
</body>
</html>