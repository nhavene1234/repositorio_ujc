<x-guest-layout>
    <div class="uj-auth-titulo">
        <h1>Criar conta</h1>
        <p>Preenche os teus dados.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="uj-form-auth">
        @csrf

        <x-campo name="name" label="Nome completo" required autofocus autocomplete="name" />
        <x-campo name="email" label="Email" type="email" required autocomplete="username" />
        <x-campo-senha name="password" label="Palavra-passe" autocomplete="new-password" dica="Mínimo de 8 caracteres." />
        <x-campo-senha name="password_confirmation" label="Repete a palavra-passe" autocomplete="new-password" />
        <div>
    <label class="uj-check">
        <input type="checkbox" name="termos" value="1" required @checked(old('termos'))>
        <span>Li e aceito os <a href="{{ route('termos') }}" target="_blank" class="uj-link">Termos e Condições</a></span>
    </label>
    @error('termos')
        <p class="uj-erro">{{ $message }}</p>
    @enderror
</div>

        <button type="submit" class="uj-btn uj-btn-negro uj-btn-largo">Criar conta</button>
    </form>

    <p class="uj-auth-troca">
        Já tens conta? <a href="{{ route('login') }}" class="uj-link">Entrar</a>
    </p>
</x-guest-layout>