<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Olá, {{ Str::before(auth()->user()->name, ' ') }}</h1>
      
    </x-slot>

    @if (session('success'))
        <div class="uj-aviso">{{ session('success') }}</div>
    @endif

    @php $percentagem = $limiteKB ? min(100, round($usadoKB / $limiteKB * 100)) : 0; @endphp

    <div class="uj-stats">
        <x-stat rotulo="Documentos partilhados" :valor="$docs->count()" />
        <x-stat rotulo="Downloads dos teus documentos" :valor="$totalDownloads" />
        <x-stat :rotulo="'Espaço usado, de ' . \App\Models\Documento::tamanhoLegivel($limiteKB)"
                :valor="\App\Models\Documento::tamanhoLegivel($usadoKB)">
            <div class="uj-barra" role="progressbar" aria-valuenow="{{ $percentagem }}" aria-valuemin="0" aria-valuemax="100">
                <span style="width: {{ $percentagem }}%"></span>
            </div>
        </x-stat>
    </div>

    <section class="uj-bloco">
        <div class="uj-bloco-topo">
            <h2>Os meus documentos</h2>
            <a href="{{ route('documentos.create') }}" class="uj-btn uj-btn-azul uj-btn-peq">Partilhar documento</a>
        </div>

        @if ($docs->isEmpty())
            <p class="uj-bloco-vazio">Ainda não partilhaste nada. Começa com um exame ou teste que tenhas guardado.</p>
        @else
            <div class="uj-tabela-caixa">
                <table class="uj-tabela">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Cadeira</th>
                            <th>Ano</th>
                            <th>Tamanho</th>
                            <th>Downloads</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($docs as $doc)
                            <tr>
                                <td>{{ $doc->titulo }}</td>
                                <td><span class="uj-selo t-{{ $doc->tipo }}">{{ ucfirst($doc->tipo) }}</span></td>
                                <td>{{ $doc->cadeira }}</td>
                                <td>{{ $doc->ano }}</td>
                                <td>{{ \App\Models\Documento::tamanhoLegivel($doc->tamanho) }}</td>
                                <td>{{ $doc->downloads }}</td>
                                <td class="acoes">
                                    <a href="{{ route('documentos.show', $doc) }}" target="_blank" class="uj-link">Ver</a>
                                    <a href="{{ route('documentos.edit', $doc) }}" class="uj-link">Editar</a>
                                    <form method="POST" action="{{ route('documentos.destroy', $doc) }}" class="uj-inline"
                                          onsubmit="return confirm('Apagar este documento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="uj-perigo">Apagar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>