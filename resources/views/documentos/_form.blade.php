@php $editar = $documento !== null; @endphp

<script>
    function envio(opcoes) {
        return {
            itens: [], erro: '', arrastando: false, enviando: false,

            legivel(bytes) {
                return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.round(bytes / 1024) + ' KB';
            },

            adicionar(evento) {
                this.erro = '';
                const dt = new DataTransfer();
                let total = 0;
                this.itens.forEach(i => { dt.items.add(i.ficheiro); total += i.ficheiro.size; });
                const permitidos = ['application/pdf', 'image/jpeg', 'image/png'];

                for (const f of Array.from(evento.target.files)) {
                    if (!permitidos.includes(f.type)) { this.erro = 'Só são aceites PDF, JPG ou PNG.'; continue; }
                    if (f.size > opcoes.maxMb * 1048576) { this.erro = f.name + ' tem mais de ' + opcoes.maxMb + ' MB.'; continue; }
                    if (Array.from(dt.files).some(x => x.name === f.name && x.size === f.size)) { continue; }
                    if (dt.files.length + opcoes.existentes >= opcoes.maxFicheiros) { this.erro = 'No máximo ' + opcoes.maxFicheiros + ' ficheiros por documento.'; break; }
                    if (total + f.size > opcoes.maxEnvioMb * 1048576) { this.erro = 'Cada envio pode ter no máximo ' + opcoes.maxEnvioMb + ' MB.'; continue; }
                    dt.items.add(f);
                    total += f.size;
                }

                this.$refs.input.files = dt.files;
                this.itens = Array.from(dt.files).map(f => ({
                    ficheiro: f,
                    nome: f.name,
                    tamanho: this.legivel(f.size),
                    preview: f.type.startsWith('image/') ? URL.createObjectURL(f) : null,
                }));
            },

            remover(indice) {
                const dt = new DataTransfer();
                this.itens.forEach((i, n) => { if (n !== indice) dt.items.add(i.ficheiro); });
                this.$refs.input.files = dt.files;
                this.itens = this.itens.filter((_, n) => n !== indice);
                this.erro = '';
            },
        };
    }
</script>

<form method="POST" enctype="multipart/form-data"
      action="{{ $editar ? route('documentos.update', $documento) : route('documentos.store') }}"
      class="uj-envio-form"
      x-data="envio({ maxMb: {{ $maxMB }}, maxFicheiros: {{ $maxFicheiros }}, maxEnvioMb: {{ $maxEnvioMB }}, existentes: {{ $editar ? $documento->ficheiros->count() : 0 }} })"
      @submit="enviando = true">
    @csrf
    @if ($editar)
        @method('PUT')
    @endif

    <section class="uj-secao">
        <h2>Ficheiros</h2>

        @if ($editar)
            <div class="uj-existentes">
                @foreach ($documento->ficheiros as $f)
                    <label class="uj-existente">
                        <input type="checkbox" name="remover[]" value="{{ $f->id }}">
                        <span>{{ $f->nome }}</span>
                        <small>{{ \App\Models\Documento::tamanhoLegivel($f->tamanho) }}</small>
                        <em>Remover</em>
                    </label>
                @endforeach
            </div>
        @endif

        <div class="uj-drop" :class="{ 'is-arrastando': arrastando }"
             @dragenter="arrastando = true" @dragleave="arrastando = false" @drop="arrastando = false">
            <input type="file" name="ficheiros[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                   x-ref="input" @change="adicionar($event)" aria-label="Escolher ficheiros"
                   @unless ($editar) required @endunless>
            <div>
                <svg class="uj-drop-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>
                </svg>
                <p class="uj-drop-titulo" x-text="itens.length ? 'Adicionar mais ficheiros' : '{{ $editar ? 'Adicionar ficheiros' : 'Arrasta os ficheiros para aqui' }}'">Arrasta os ficheiros para aqui</p>
                <p class="uj-drop-info">ou clica para escolher. PDF, JPG ou PNG, até {{ $maxFicheiros }} ficheiros de {{ $maxMB }} MB.</p>
            </div>
        </div>

        <div class="uj-miniaturas" x-show="itens.length" x-cloak>
            <template x-for="(item, indice) in itens" :key="item.nome + indice">
                <div class="uj-mini">
                    <img x-show="item.preview" :src="item.preview" alt="">
                    <div class="tile" x-show="!item.preview">PDF</div>
                    <p x-text="item.nome"></p>
                    <small x-text="item.tamanho"></small>
                    <button type="button" @click="remover(indice)" aria-label="Remover ficheiro">&times;</button>
                </div>
            </template>
        </div>

        <p class="uj-erro" x-show="erro" x-text="erro" x-cloak></p>
        @error('ficheiros')
            <p class="uj-erro">{{ $message }}</p>
        @enderror
        @error('ficheiros.*')
            <p class="uj-erro">{{ $message }}</p>
        @enderror
    </section>

    <section class="uj-secao">
        <h2>Sobre o documento</h2>

        <div>
            <span class="uj-label">Tipo</span>
            <div class="uj-tipos-escolha">
                @foreach (['exame' => 'Exame', 'teste' => 'Teste', 'ficha' => 'Ficha'] as $valor => $nome)
                    <label class="uj-opcao t-{{ $valor }}">
                        <input type="radio" name="tipo" value="{{ $valor }}" @checked(old('tipo', $documento?->tipo ?? 'exame') === $valor)>
                        <span class="uj-opcao-cor"></span>
                        <span class="uj-opcao-nome">{{ $nome }}</span>
                    </label>
                @endforeach
            </div>
            @error('tipo')
                <p class="uj-erro">{{ $message }}</p>
            @enderror
        </div>

        <x-campo name="titulo" label="Título" :value="$documento?->titulo" placeholder="Exame de Cálculo I, época normal" required maxlength="150" />

        <div class="uj-duas">
            <div>
                <label for="curso_id" class="uj-label">Curso</label>
                <select id="curso_id" name="curso_id" class="uj-input" required>
                    <option value="">Escolhe o curso</option>
                    @foreach ($cursos as $curso)
                        <option value="{{ $curso->id }}" @selected((string) old('curso_id', $documento?->curso_id) === (string) $curso->id)>{{ $curso->rotulo }}</option>
                    @endforeach
                </select>
                @if ($cursos->isEmpty())
                    <p class="uj-erro">Ainda não há cursos. Pede ao administrador para os adicionar.</p>
                @endif
                @error('curso_id')
                    <p class="uj-erro">{{ $message }}</p>
                @enderror
            </div>

            <x-campo name="cadeira" label="Cadeira" :value="$documento?->cadeira" list="lista-cadeiras" placeholder="Cálculo I" required maxlength="120" />
        </div>

        <datalist id="lista-cadeiras">
            @foreach ($cadeiras as $cadeira)
                <option value="{{ $cadeira }}">
            @endforeach
        </datalist>

        <div class="uj-duas">
            <x-campo name="ano" label="Ano" type="number" :value="$documento?->ano ?? date('Y')" min="2000" :max="date('Y')" required />

            <div>
                <label for="semestre" class="uj-label">Semestre <small>(opcional)</small></label>
                <select id="semestre" name="semestre" class="uj-input">
                    <option value="">Não indicado</option>
                    <option value="1" @selected((string) old('semestre', $documento?->semestre) === '1')>1.º semestre</option>
                    <option value="2" @selected((string) old('semestre', $documento?->semestre) === '2')>2.º semestre</option>
                </select>
                @error('semestre')
                    <p class="uj-erro">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="descricao" class="uj-label">Descrição <small>(opcional)</small></label>
            <textarea id="descricao" name="descricao" rows="3" maxlength="500" class="uj-input">{{ old('descricao', $documento?->descricao) }}</textarea>
            @error('descricao')
                <p class="uj-erro">{{ $message }}</p>
            @enderror
        </div>

        @unless ($editar)
            <div>
                <label class="uj-check">
                    <input type="checkbox" name="confirmo" value="1" required @checked(old('confirmo'))>
                    Confirmo que tenho o direito de partilhar este material.
                </label>
                @error('confirmo')
                    <p class="uj-erro">{{ $message }}</p>
                @enderror
            </div>
        @endunless
    </section>

    <div class="uj-envio-acoes">
        <button type="submit" class="uj-btn uj-btn-negro uj-btn-grande" :disabled="enviando">
            <span x-text="enviando ? 'A enviar...' : '{{ $editar ? 'Guardar alterações' : 'Partilhar documento' }}'">{{ $editar ? 'Guardar alterações' : 'Partilhar documento' }}</span>
        </button>
        <a href="{{ $editar ? route('documentos.show', $documento) : route('documentos.index') }}" class="uj-link">Cancelar</a>
    </div>
</form>