<x-guest-layout>
    <div class="uj-auth-titulo">
        <h1>Entrar</h1>
        <p>Acede à tua conta.</p>
    </div>

    @if (session('status'))
        <div class="uj-aviso">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="uj-form-auth">
        @csrf

        <x-campo name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-campo-senha name="password" label="Palavra-passe" autocomplete="current-password" />

        <div class="uj-auth-extra">
            <label class="uj-check">
                <input type="checkbox" name="remember"> Manter sessão iniciada
            </label>
            <a href="{{ route('password.request') }}" class="uj-link">Esqueceste a palavra-passe?</a>
        </div>

        <button type="submit" class="uj-btn uj-btn-negro uj-btn-largo">Entrar</button>
    </form>

    <p class="uj-auth-troca">
        Ainda não tens conta? <a href="{{ route('register') }}" class="uj-link">Criar conta</a>
    </p>
</x-guest-layout>