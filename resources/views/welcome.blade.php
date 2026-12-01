<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Repositório UJC') }}</title>
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <section class="uj-hero">
        <div class="uj-wrap">
            <div class="uj-hero-corpo">
                <div class="uj-hero-esq">
                    <a href="{{ url('/') }}" class="uj-logo uj-logo-claro">
                        <img src="{{ asset('img/ujc-monograma-claro.png') }}" alt="UJC">
                        <span class="uj-logo-texto">Repositório</span>
                    </a>

                   <h1>Seja bem-vindo<br>ao<br>Repositório da UJC</h1>
                </div>

                <div class="uj-hero-dir">
                    <h2>Encontre todo o material de apoio dos anos passados</h2>

                    <div class="uj-tags">
                        <span class="uj-tag">Exames</span>
                        <span class="uj-tag">Testes</span>
                        <span class="uj-tag">Fichas</span>
                    </div>

                    <div class="uj-hero-botoes">
                        @auth
                            <a href="{{ route('documentos.index') }}" class="uj-btn uj-btn-negro uj-btn-grande">Ver documentos</a>
                        @else
                            <a href="{{ route('login') }}" class="uj-btn uj-btn-negro uj-btn-grande">Entrar</a>
                            <a href="{{ route('register') }}" class="uj-btn uj-btn-leve uj-btn-grande">Criar conta</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>