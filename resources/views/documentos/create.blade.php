<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Partilhar documento</h1>
    </x-slot>

    @php $percentagem = $limiteKB ? min(100, round($usadoKB / $limiteKB * 100)) : 0; @endphp

    <div class="uj-envio">
        @include('documentos._form', ['documento' => null])

        <aside class="uj-envio-lado">
            <div class="uj-cartao">
                <h2>O teu espaço</h2>
                <div class="uj-stat-valor" style="margin-top: 12px">{{ \App\Models\Documento::tamanhoLegivel($usadoKB) }}</div>
                <div class="uj-stat-rotulo">usados de {{ \App\Models\Documento::tamanhoLegivel($limiteKB) }}</div>
                <div class="uj-barra" role="progressbar" aria-valuenow="{{ $percentagem }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $percentagem }}%"></span>
                </div>

                <div style="margin-top: 18px">
                    <div class="uj-linha-info"><span>Envios hoje</span><strong>{{ $hoje }} de {{ $maxDia }}</strong></div>
                    <div class="uj-linha-info"><span>Ficheiros por documento</span><strong>até {{ $maxFicheiros }}</strong></div>
                    <div class="uj-linha-info"><span>Máximo por ficheiro</span><strong>{{ $maxMB }} MB</strong></div>
                </div>
            </div>
        </aside>
    </div>
</x-app-layout>