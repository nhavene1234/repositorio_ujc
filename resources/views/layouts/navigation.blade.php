<header class="uj-nav" x-data="{ aberto: false }">
    <div class="uj-wrap uj-nav-linha">
        <a href="{{ route('documentos.index') }}" class="uj-logo">
            <img src="{{ asset('img/ujc-monograma.png') }}" alt="UJC">
            <span class="uj-logo-texto">Repositório</span>
        </a>

        <nav class="uj-links" :class="{ 'is-aberto': aberto }" aria-label="Principal">
            <a href="{{ route('documentos.index') }}" class="{{ request()->routeIs('documentos.index') ? 'is-activo' : '' }}">Documentos</a>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-activo' : '' }}">O meu painel</a>
            @if (auth()->user()->is_admin)
                <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'is-activo' : '' }}">Administração</a>
            @endif
        </nav>

        <div class="uj-nav-dir">
            <a href="{{ route('documentos.create') }}" class="uj-btn uj-btn-azul uj-btn-peq">Partilhar</a>

            <div class="uj-user" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <button type="button" class="uj-user-btn" @click="open = !open" :aria-expanded="open">
                    <span class="uj-avatar">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="uj-user-nome">{{ Str::before(auth()->user()->name, ' ') }}</span>
                </button>
                <div class="uj-menu" x-show="open" x-cloak>
                    <a href="{{ route('profile.edit') }}">O meu perfil</a>
                    <a href="{{ route('termos') }}" target="_blank">Termos e condições</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Sair</button>
                    </form>
                </div>
            </div>

            <button type="button" class="uj-burger" @click="aberto = !aberto" :aria-expanded="aberto">Menu</button>
        </div>
    </div>
</header>

