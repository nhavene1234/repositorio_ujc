<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">O meu perfil</h1>
    </x-slot>

    @php $user = auth()->user(); @endphp

    <div class="uj-perfil">
        <aside class="uj-perfil-lado">
            <div class="uj-perfil-avatar">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</div>
            <h2 class="uj-perfil-nome">{{ $user->name }}</h2>
            <p class="uj-perfil-email">{{ $user->email }}</p>

            <div class="uj-perfil-dados">
                <div>
                    <strong>{{ $user->documentos()->count() }}</strong>
                    <span>Documentos</span>
                </div>
                <div>
                    <strong>{{ \App\Models\Documento::tamanhoLegivel((int) $user->documentos()->sum('tamanho')) }}</strong>
                    <span>Espaço usado</span>
                </div>
            </div>

            <p class="uj-perfil-desde">Membro desde {{ $user->created_at->format('d/m/Y') }}</p>
        </aside>

        <div class="uj-perfil-col">
            {{-- Dados pessoais --}}
            <section class="uj-cartao">
                <h2>Dados pessoais</h2>

                @if (session('status') === 'profile-updated')
                    <div class="uj-aviso" style="margin: 14px 0 0">Dados guardados.</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <x-campo name="name" label="Nome" :value="$user->name" required autocomplete="name" />
                    <x-campo name="email" label="Email" type="email" :value="$user->email" required autocomplete="username" />

                    <div>
                        <button type="submit" class="uj-btn uj-btn-negro">Guardar alterações</button>
                    </div>
                </form>
            </section>

            {{-- Palavra-passe --}}
            <section class="uj-cartao">
                <h2>Alterar palavra-passe</h2>
                <p class="uj-cartao-sub">Usa pelo menos 8 caracteres.</p>

                @if (session('status') === 'password-updated')
                    <div class="uj-aviso" style="margin: 14px 0 0">Palavra-passe alterada.</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <x-campo-senha name="current_password" label="Palavra-passe actual" bag="updatePassword" autocomplete="current-password" />
                    <x-campo-senha name="password" label="Nova palavra-passe" bag="updatePassword" autocomplete="new-password" />
                    <x-campo-senha name="password_confirmation" label="Repete a nova palavra-passe" bag="updatePassword" autocomplete="new-password" />

                    <div>
                        <button type="submit" class="uj-btn uj-btn-negro">Alterar palavra-passe</button>
                    </div>
                </form>
            </section>

            {{-- Apagar conta --}}
            <section class="uj-cartao uj-cartao-perigo"
                     x-data="{ aberto: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
                <h2>Apagar conta</h2>
                <p class="uj-cartao-sub">Apaga a tua conta e todos os documentos que partilhaste. Não dá para desfazer.</p>

                <div style="margin-top: 18px">
                    <button type="button" class="uj-btn uj-btn-perigo" @click="aberto = true">Apagar a minha conta</button>
                </div>

                <div class="uj-modal-fundo" x-show="aberto" x-cloak @keydown.escape.window="aberto = false">
                    <div class="uj-modal" @click.outside="aberto = false">
                        <h2>Apagar a conta?</h2>
                        <p class="uj-cartao-sub">Escreve a tua palavra-passe para confirmar.</p>

                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('DELETE')

                            <x-campo-senha name="password" id="senha_apagar" label="Palavra-passe" bag="userDeletion" autocomplete="current-password" />

                            <div class="uj-modal-acoes">
                                <button type="button" class="uj-btn uj-btn-leve" @click="aberto = false">Cancelar</button>
                                <button type="submit" class="uj-btn uj-btn-perigo">Apagar conta</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>