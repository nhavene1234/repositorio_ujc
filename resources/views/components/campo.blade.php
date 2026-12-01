@props(['name', 'label', 'type' => 'text', 'value' => null, 'bag' => null, 'dica' => null, 'id' => null])

@php
    $campoId = $id ?? $name;
    $erros = $bag ? $errors->getBag($bag)->get($name) : $errors->get($name);
@endphp

<div>
    <label for="{{ $campoId }}" class="uj-label">{!! $label !!}</label>
    <input id="{{ $campoId }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           {{ $attributes->merge(['class' => 'uj-input']) }}>
    @if ($dica)
        <p class="uj-ajuda">{{ $dica }}</p>
    @endif
    @foreach ($erros as $mensagem)
        <p class="uj-erro">{{ $mensagem }}</p>
    @endforeach
</div>