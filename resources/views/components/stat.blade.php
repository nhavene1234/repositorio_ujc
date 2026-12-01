@props(['rotulo', 'valor'])

<div class="uj-stat">
    <div class="uj-stat-valor">{{ $valor }}</div>
    <div class="uj-stat-rotulo">{{ $rotulo }}</div>
    {{ $slot }}
</div>