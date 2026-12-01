@props(['name' => 'password', 'label' => 'Palavra-passe', 'autocomplete' => 'current-password', 'bag' => null, 'dica' => null, 'id' => null])

@php
    $campoId = $id ?? $name;
    $erros = $bag ? $errors->getBag($bag)->get($name) : $errors->get($name);
@endphp

<div x-data="{ ver: false }">
    <label for="{{ $campoId }}" class="uj-label">{{ $label }}</label>
    <div class="uj-senha">
        <input id="{{ $campoId }}" name="{{ $name }}" type="password" :type="ver ? 'text' : 'password'"
               autocomplete="{{ $autocomplete }}" class="uj-input" required>
        <button type="button" class="uj-senha-btn" @click="ver = !ver" x-text="ver ? 'Esconder' : 'Mostrar'">Mostrar</button>
    </div>
    @if ($dica)
        <p class="uj-ajuda">{{ $dica }}</p>
    @endif
    @foreach ($erros as $mensagem)
        <p class="uj-erro">{{ $mensagem }}</p>
    @endforeach
</div>