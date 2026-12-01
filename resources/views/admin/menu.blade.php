@php $abertas = \App\Models\Denuncia::where('estado', 'aberta')->count(); @endphp

<nav class="uj-abas" aria-label="Administração">
    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'is-activo' : '' }}">Visão geral</a>
    <a href="{{ route('admin.estatisticas') }}" class="{{ request()->routeIs('admin.estatisticas') ? 'is-activo' : '' }}">Estatísticas</a>
    <a href="{{ route('admin.cursos.index') }}" class="{{ request()->routeIs('admin.cursos.*') ? 'is-activo' : '' }}">Cursos</a>
    <a href="{{ route('admin.denuncias.index') }}" class="{{ request()->routeIs('admin.denuncias.*') ? 'is-activo' : '' }}">
        Denúncias @if ($abertas)<span class="uj-badge">{{ $abertas }}</span>@endif
    </a>
</nav>