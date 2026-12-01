<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">{{ $documento->titulo }}</h1>
    </x-slot>

    @if (session('success'))
        <div class="uj-aviso">{{ session('success') }}</div>
    @endif

    @php
        $total = $documento->ficheiros->count();
        $ehDono = $documento->user_id === auth()->id();
        $jaDenunciou = ! $ehDono && $documento->denuncias()->where('user_id', auth()->id())->exists();
    @endphp

    <p style="margin: 0 0 16px"><a href="{{ route('documentos.index') }}" class="uj-link">Voltar aos documentos</a></p>

    <div class="uj-detalhe">
        <div class="uj-paginas">
            @foreach ($documento->ficheiros as $i => $f)
                <article class="uj-pagina" id="ficheiro-{{ $f->id }}">
                    <div class="uj-pagina-topo">
                        <strong>{{ $f->nome }}</strong>
                        @if ($total > 1)
                            <small>{{ $i + 1 }} de {{ $total }}</small>
                        @endif
                        <small>{{ \App\Models\Documento::tamanhoLegivel($f->tamanho) }}</small>
                        <a href="{{ route('ficheiros.ver', $f) }}" target="_blank" class="uj-link">Abrir</a>
                        <a href="{{ route('ficheiros.baixar', $f) }}" class="uj-link">Baixar</a>
                    </div>

                    @if ($f->ehImagem())
                        <img src="{{ route('ficheiros.ver', $f) }}" alt="{{ $f->nome }}" loading="lazy">
                    @else
                        <iframe src="{{ route('ficheiros.ver', $f) }}" title="{{ $f->nome }}" loading="lazy"></iframe>
                    @endif
                </article>
            @endforeach
        </div>

        <aside class="uj-lado-doc t-{{ $documento->tipo }}">
            <div class="uj-doc-topo">
                <span class="uj-doc-ano">{{ $documento->ano }}</span>
                <span class="uj-selo">{{ ucfirst($documento->tipo) }}</span>
            </div>

            <dl class="uj-dl">
                <div><dt>Curso</dt><dd>{{ $documento->curso?->sigla ?? 'Sem curso' }}</dd></div>
                <div><dt>Cadeira</dt><dd>{{ $documento->cadeira }}</dd></div>
                @if ($documento->semestre)
                    <div><dt>Semestre</dt><dd>{{ $documento->semestre }}.º</dd></div>
                @endif
                <div><dt>Partilhado por</dt><dd>{{ $documento->user->name }}</dd></div>
                <div><dt>Data</dt><dd>{{ $documento->created_at->format('d/m/Y') }}</dd></div>
                <div><dt>Tamanho</dt><dd>{{ \App\Models\Documento::tamanhoLegivel($documento->tamanho) }}</dd></div>
                <div><dt>Downloads</dt><dd>{{ $documento->downloads }}</dd></div>
            </dl>

            @if ($documento->descricao)
                <p style="margin: 16px 0 0; color: var(--suave); font-size: 14.5px">{{ $documento->descricao }}</p>
            @endif

            @if ($total > 1)
                <nav class="uj-indice" aria-label="Ficheiros do documento">
                    <span class="uj-label" style="margin: 18px 0 4px">Ir para</span>
                    @foreach ($documento->ficheiros as $i => $f)
                        <a href="#ficheiro-{{ $f->id }}">
                            <span>{{ $i + 1 }}. {{ \Illuminate\Support\Str::limit($f->nome, 28) }}</span>
                            <small>{{ \App\Models\Documento::tamanhoLegivel($f->tamanho) }}</small>
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="uj-detalhe-acoes">
                @can('update', $documento)
                    <a href="{{ route('documentos.edit', $documento) }}" class="uj-btn uj-btn-leve uj-btn-peq">Editar</a>
                @endcan

                @can('delete', $documento)
                    <form method="POST" action="{{ route('documentos.destroy', $documento) }}"
                          onsubmit="return confirm('Apagar este documento?')">
                        @csrf
                        @method('DELETE')
                        <button class="uj-perigo">Apagar</button>
                    </form>
                @endcan
            </div>

            @unless ($ehDono)
                <div style="margin-top: 16px" x-data="{ aberto: {{ ($errors->has('motivo') || $errors->has('detalhes')) ? 'true' : 'false' }} }">
                    @if ($jaDenunciou)
                        <p class="uj-ajuda" style="margin: 0">Já denunciaste este documento.</p>
                    @else
                        <button type="button" class="uj-perigo" @click="aberto = true">Denunciar</button>

                        <div class="uj-modal-fundo" x-show="aberto" x-cloak @keydown.escape.window="aberto = false">
                            <div class="uj-modal" @click.outside="aberto = false">
                                <h2>Denunciar documento</h2>

                                <form method="POST" action="{{ route('denuncias.store', $documento) }}"
                                      style="display: grid; gap: 18px; margin-top: 16px">
                                    @csrf

                                    <div>
                                        <label for="motivo" class="uj-label">Motivo</label>
                                        <select id="motivo" name="motivo" class="uj-input" required>
                                            <option value="">Escolhe o motivo</option>
                                            @foreach (\App\Models\Denuncia::MOTIVOS as $valor => $nome)
                                                <option value="{{ $valor }}" @selected(old('motivo') === $valor)>{{ $nome }}</option>
                                            @endforeach
                                        </select>
                                        @error('motivo')
                                            <p class="uj-erro">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="detalhes" class="uj-label">Detalhes <small>(opcional)</small></label>
                                        <textarea id="detalhes" name="detalhes" rows="3" maxlength="500" class="uj-input">{{ old('detalhes') }}</textarea>
                                        @error('detalhes')
                                            <p class="uj-erro">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="uj-modal-acoes">
                                        <button type="button" class="uj-btn uj-btn-leve" @click="aberto = false">Cancelar</button>
                                        <button type="submit" class="uj-btn uj-btn-perigo">Enviar denúncia</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @endunless
        </aside>
    </div>
</x-app-layout>