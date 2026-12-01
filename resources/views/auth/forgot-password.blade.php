<x-guest-layout>
    <div class="uj-auth-titulo">
        <h1>Recuperar acesso</h1>
        <p>Indica o teu email e enviamos um link para criares uma nova palavra-passe.</p>
    </div>

    @if (session('status'))
        <div class="uj-aviso">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="uj-form-auth">
        @csrf

        <x-campo name="email" label="Email" type="email" required autofocus />

        <button type="submit" class="uj-btn uj-btn-negro uj-btn-largo">Enviar link</button>
    </form>

    <p class="uj-auth-troca">
        <a href="{{ route('login') }}" class="uj-link">Voltar a Entrar</a>
    </p>
</x-guest-layout>