<x-guest-layout>
    <div class="uj-auth-titulo">
        <h1>Nova palavra-passe</h1>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="uj-form-auth">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-campo name="email" label="Email" type="email" :value="$request->email" required autofocus autocomplete="username" />
        <x-campo-senha name="password" label="Nova palavra-passe" autocomplete="new-password" dica="Mínimo de 8 caracteres." />
        <x-campo-senha name="password_confirmation" label="Repete a nova palavra-passe" autocomplete="new-password" />

        <button type="submit" class="uj-btn uj-btn-negro uj-btn-largo">Guardar palavra-passe</button>
    </form>
</x-guest-layout>