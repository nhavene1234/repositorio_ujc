<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Denúncias</h1>
    </x-slot>

    @include('admin.menu')

    @if (session('success'))
        <div class="uj-aviso">{{ session('success') }}</div>
    @endif

    <div class="uj-chips">
        <a href="{{ route('admin.denuncias.index') }}" class="uj-chip {{ $estado === 'aberta' ? 'is-activo' : '' }}">Abertas</a>
        <a href="{{ route('admin.denuncias.index', ['estado' => 'resolvidas']) }}" class="uj-chip {{ $estado === 'resolvida' ? 'is-activo' : '' }}">Resolvidas</a>
    </div>

    <section class="uj-bloco">
        @if ($denuncias->isEmpty())
            <p class="uj-bloco-vazio">Não há denúncias {{ $estado === 'aberta' ? 'abertas' : 'resolvidas' }}.</p>
        @else
            <div class="uj-tabela-caixa">
                <table class="uj-tabela">
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Motivo</th>
                            <th>Detalhes</th>
                            <th>Denunciado por</th>
                            <th>Data</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($denuncias as $d)
                            <tr>
                                <td>
                                    <a href="{{ route('documentos.show', $d->documento) }}" target="_blank" class="uj-link">{{ $d->documento->titulo }}</a><br>
                                    <small style="color: var(--suave)">por {{ $d->documento->user->name }}</small>
                                </td>
                                <td>{{ $d->motivo_rotulo }}</td>
                                <td title="{{ $d->detalhes }}">{{ \Illuminate\Support\Str::limit($d->detalhes, 80) ?: '-' }}</td>
                                <td>{{ $d->user->name }}</td>
                                <td>{{ $d->created_at->format('d/m/Y') }}</td>
                                <td class="acoes">
                                    @if ($d->estado === 'aberta')
                                        <form method="POST" action="{{ route('admin.denuncias.update', $d) }}" class="uj-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="acao" value="manter">
                                            <button class="uj-botao-link">Manter</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.denuncias.update', $d) }}" class="uj-inline"
                                              onsubmit="return confirm('Apagar o documento e os seus ficheiros?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="acao" value="apagar">
                                            <button class="uj-perigo">Apagar documento</button>
                                        </form>
                                    @else
                                        <small style="color: var(--suave)">Resolvida em {{ $d->resolvida_em?->format('d/m/Y') }}</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="uj-bloco-pag">{{ $denuncias->links() }}</div>
        @endif
    </section>
</x-app-layout>