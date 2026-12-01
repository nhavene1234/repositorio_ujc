<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Administração</h1>
        <p class="uj-sub">Moderação de documentos e utilizadores.</p>
    </x-slot>
    @include('admin.menu')

    @if (session('success'))
        <div class="uj-aviso">{{ session('success') }}</div>
    @endif

    <div class="uj-stats">
        <x-stat rotulo="Utilizadores" :valor="$totalUsers" />
        <x-stat rotulo="Documentos" :valor="$totalDocs" />
        <x-stat rotulo="Downloads" :valor="$totalDownloads" />
        <x-stat rotulo="Espaço usado" :valor="\App\Models\Documento::tamanhoLegivel($totalMB * 1024)" />
    </div>

    <section class="uj-bloco">
        <div class="uj-bloco-topo"><h2>Todos os documentos</h2></div>
        <div class="uj-tabela-caixa">
            <table class="uj-tabela">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Cadeira</th>
                        <th>Ano</th>
                        <th>Partilhado por</th>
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
                            <td>{{ $doc->user->name }}</td>
                            <td class="acoes">
                                <a href="{{ route('documentos.show', $doc) }}" target="_blank" class="uj-link">Ver</a>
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
        <div class="uj-bloco-pag">{{ $docs->links() }}</div>
    </section>

    <section class="uj-bloco">
        <div class="uj-bloco-topo"><h2>Utilizadores</h2></div>
        <div class="uj-tabela-caixa">
            <table class="uj-tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Documentos</th>
                        <th>Registado em</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>
                                {{ $u->name }}
                                @if ($u->is_admin)
                                    <span class="uj-etiqueta-admin">admin</span>
                                @endif
                            </td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->documentos_count }}</td>
                            <td>{{ $u->created_at->format('d/m/Y') }}</td>
                            <td class="acoes">
                                @unless ($u->is_admin)
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="uj-inline"
                                          onsubmit="return confirm('Apagar este utilizador e todos os seus documentos?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="uj-perigo">Apagar</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="uj-bloco-pag">{{ $users->links() }}</div>
    </section>
</x-app-layout>