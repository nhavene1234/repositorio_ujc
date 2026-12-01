<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Cursos</h1>
    </x-slot>

    @include('admin.menu')

    @if (session('success'))
        <div class="uj-aviso">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="uj-aviso" style="border-left-color: var(--caneta)">{{ $errors->first() }}</div>
    @endif

    <section class="uj-cartao" style="margin-bottom: 24px">
        <h2>Adicionar curso</h2>
        <form method="POST" action="{{ route('admin.cursos.store') }}">
            @csrf
            <div class="uj-duas">
                <div>
                    <label for="sigla" class="uj-label">Sigla</label>
                    <input id="sigla" name="sigla" class="uj-input" placeholder="ETSI" required maxlength="20">
                </div>
                <div>
                    <label for="nome" class="uj-label">Nome completo <small>(opcional)</small></label>
                    <input id="nome" name="nome" class="uj-input" maxlength="120">
                </div>
            </div>
            <div>
                <button type="submit" class="uj-btn uj-btn-negro">Adicionar curso</button>
            </div>
        </form>
    </section>

    <section class="uj-bloco">
        <div class="uj-bloco-topo"><h2>Cursos existentes</h2></div>

        @if ($cursos->isEmpty())
            <p class="uj-bloco-vazio">Ainda não há cursos. Adiciona o primeiro acima.</p>
        @else
            <div class="uj-tabela-caixa">
                <table class="uj-tabela">
                    <thead>
                        <tr>
                            <th>Sigla</th>
                            <th>Nome</th>
                            <th>Documentos</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $c)
                            <tr>
                                <td><input form="editar-{{ $c->id }}" name="sigla" value="{{ $c->sigla }}" class="uj-input" required maxlength="20" style="max-width: 140px"></td>
                                <td><input form="editar-{{ $c->id }}" name="nome" value="{{ $c->nome }}" class="uj-input" maxlength="120"></td>
                                <td>{{ $c->documentos_count }}</td>
                                <td class="acoes">
                                    <button form="editar-{{ $c->id }}" class="uj-botao-link">Guardar</button>
                                    @if ($c->documentos_count === 0)
                                        <button form="apagar-{{ $c->id }}" class="uj-perigo" onclick="return confirm('Apagar este curso?')">Apagar</button>
                                    @endif

                                    <form id="editar-{{ $c->id }}" method="POST" action="{{ route('admin.cursos.update', $c) }}">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                    <form id="apagar-{{ $c->id }}" method="POST" action="{{ route('admin.cursos.destroy', $c) }}">
                                        @csrf
                                        @method('DELETE')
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