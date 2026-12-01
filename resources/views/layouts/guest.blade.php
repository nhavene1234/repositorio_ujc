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
    <div class="uj-auth">
        <aside class="uj-auth-lado">
            <a href="{{ url('/') }}" class="uj-logo uj-logo-claro">
                <img src="{{ asset('img/ujc-monograma-claro.png') }}" alt="UJC">
                <span class="uj-logo-texto">Repositório</span>
            </a>
            <div>
    <h2>Bem-vindo<br>ao<br>Repositório da UJC</h2>
</div>
        </aside>

        <section class="uj-auth-form">
            <div class="uj-auth-caixa">{{ $slot }}</div>
        </section>
    </div>
</body>
</html>