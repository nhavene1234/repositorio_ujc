<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Documentos</h1>
    </x-slot>

    @if (session('success'))
        <div class="uj-aviso">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('documentos.index') }}" class="uj-busca">
        @if (request('tipo'))
            <input type="hidden" name="tipo" value="{{ request('tipo') }}">
        @endif

        <input type="search" name="cadeira" value="{{ request('cadeira') }}" class="uj-input uj-busca-texto"
               placeholder="Procura por cadeira, curso ou título" aria-label="Pesquisar">

        <select name="curso" class="uj-input" aria-label="Curso" onchange="this.form.submit()">
            <option value="">Todos os cursos</option>
            @foreach ($cursos as $curso)
                <option value="{{ $curso->id }}" @selected((string) request('curso') === (string) $curso->id)>{{ $curso->sigla }}</option>
            @endforeach
        </select>

        <input type="number" name="ano" value="{{ request('ano') }}" class="uj-input" placeholder="Ano" aria-label="Ano">

        <select name="ordenar" class="uj-input" aria-label="Ordenar" onchange="this.form.submit()">
            @foreach ($ordenacoes as $valor => $nome)
                <option value="{{ $valor }}" @selected($ordenar === $valor)>{{ $nome }}</option>
            @endforeach
        </select>

        <button class="uj-btn uj-btn-negro">Procurar</button>
    </form>

    @php $tipos = ['' => 'Todos', 'exame' => 'Exames', 'teste' => 'Testes', 'ficha' => 'Fichas']; @endphp
    <div class="uj-chips">
        @foreach ($tipos as $valor => $nome)
            <a href="{{ route('documentos.index', array_filter(array_merge(request()->except('tipo', 'page'), ['tipo' => $valor]))) }}"
               class="uj-chip {{ (request('tipo') ?? '') === $valor ? 'is-activo' : '' }}">{{ $nome }}</a>
        @endforeach
    </div>

    @if ($docs->isEmpty())
        <div class="uj-vazio">
            @if (request()->hasAny(['tipo', 'cadeira', 'ano', 'curso']))
                <h2>Nada encontrado</h2>
                <p>Experimenta outra pesquisa ou limpa os filtros.</p>
                <a href="{{ route('documentos.index') }}" class="uj-btn uj-btn-leve">Limpar filtros</a>
            @else
                <h2>Ainda não há documentos</h2>
                <p>Partilha o primeiro exame ou teste e ajuda os colegas.</p>
                <a href="{{ route('documentos.create') }}" class="uj-btn uj-btn-azul">Partilhar documento</a>
            @endif
        </div>
    @else
        <div class="uj-grade">
            @foreach ($docs as $doc)
                <article class="uj-doc t-{{ $doc->tipo }}">
                    <div class="uj-doc-topo">
                        <span class="uj-doc-ano">{{ $doc->ano }}</span>
                        <span class="uj-selo">{{ ucfirst($doc->tipo) }}</span>
                    </div>

                    <h3 class="uj-doc-titulo">{{ $doc->titulo }}</h3>
                    <p class="uj-doc-cadeira">
                        {{ $doc->cadeira }}@if ($doc->curso), {{ $doc->curso->sigla }}@endif
                        @if ($doc->semestre), {{ $doc->semestre }}.º semestre @endif
                    </p>

                    @if ($doc->descricao)
                        <p class="uj-doc-desc">{{ $doc->descricao }}</p>
                    @endif

                    <ul class="uj-meta">
                        <li>Por {{ $doc->user->name }}</li>
                        <li>{{ $doc->ficheiros->count() }} {{ $doc->ficheiros->count() === 1 ? 'ficheiro' : 'ficheiros' }}, {{ \App\Models\Documento::tamanhoLegivel($doc->tamanho) }}</li>
                        <li>{{ $doc->downloads }} {{ $doc->downloads === 1 ? 'download' : 'downloads' }}</li>
                    </ul>

                    <div class="uj-doc-acoes">
                        <a href="{{ route('documentos.show', $doc) }}" class="uj-btn uj-btn-leve uj-btn-peq">Abrir</a>

                        @if ($doc->ficheiros->count() === 1)
                            <a href="{{ route('ficheiros.baixar', $doc->ficheiros->first()) }}" class="uj-btn uj-btn-negro uj-btn-peq">Baixar</a>
                        @endif

                        @can('update', $doc)
                            <a href="{{ route('documentos.edit', $doc) }}" class="uj-link" style="margin-left: auto">Editar</a>
                        @endcan

                        @can('delete', $doc)
                            <form method="POST" action="{{ route('documentos.destroy', $doc) }}"
                                  onsubmit="return confirm('Apagar este documento?')">
                                @csrf
                                @method('DELETE')
                                <button class="uj-perigo">Apagar</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        <div style="margin-top: 28px">{{ $docs->links() }}</div>
    @endif
</x-app-layout>