<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Estatísticas</h1>
    </x-slot>

    @include('admin.menu')

    <div class="uj-stats">
        <x-stat rotulo="Utilizadores" :valor="$totalUsers">
            <div class="uj-ajuda">{{ $novosUsers }} nos últimos 30 dias</div>
        </x-stat>
        <x-stat rotulo="Documentos" :valor="$totalDocs">
            <div class="uj-ajuda">{{ $novosDocs }} nos últimos 30 dias</div>
        </x-stat>
        <x-stat rotulo="Downloads" :valor="$downloads" />
        <x-stat rotulo="Espaço usado" :valor="\App\Models\Documento::tamanhoLegivel($espacoKB)" />
        <x-stat rotulo="Já partilharam" :valor="$percPartilham . '%'">
            <div class="uj-ajuda">{{ $partilhadores }} de {{ $totalUsers }} utilizadores</div>
        </x-stat>
        <x-stat rotulo="Denúncias abertas" :valor="$denunciasAbertas" />
    </div>

    <div class="uj-duas" style="margin-bottom: 24px">
        <x-grafico titulo="Novos utilizadores por semana" :serie="$serieUsers" />
        <x-grafico titulo="Documentos partilhados por semana" :serie="$serieDocs" />
    </div>

    <div class="uj-duas" style="margin-bottom: 24px">
        <x-ranking titulo="Documentos mais baixados" :linhas="$topDocs" unidade="downloads" />
        <x-ranking titulo="Cadeiras com mais downloads" :linhas="$topCadeiras" unidade="downloads" />
    </div>

    <div class="uj-duas" style="margin-bottom: 24px">
        <x-ranking titulo="Documentos por curso" :linhas="$docsPorCurso" unidade="documentos" />
        <x-ranking titulo="Downloads por curso" :linhas="$downloadsPorCurso" unidade="downloads" />
    </div>

    <div class="uj-duas" style="margin-bottom: 24px">
        <x-ranking titulo="Por tipo" :linhas="$porTipo" unidade="documentos" />
        <x-ranking titulo="Por ano da prova" :linhas="$porAno" unidade="documentos" />
    </div>

    <x-ranking titulo="Quem mais partilha" :linhas="$topPartilha" unidade="documentos" />
</x-app-layout>