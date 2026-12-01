@props(['titulo', 'serie'])

@php $max = max(1, collect($serie)->max('valor') ?? 0); @endphp

<section class="uj-cartao">
    <h2>{{ $titulo }}</h2>

    <div class="uj-grafico" role="img" aria-label="{{ $titulo }}">
        @foreach ($serie as $ponto)
            <div class="uj-coluna" title="Semana de {{ $ponto['rotulo'] }}: {{ $ponto['valor'] }}">
                <span class="uj-coluna-valor">{{ $ponto['valor'] }}</span>
                <div class="uj-coluna-area">
                    <div class="uj-coluna-barra" style="height: {{ round($ponto['valor'] / $max * 100) }}%"></div>
                </div>
                <span class="uj-coluna-rotulo">{{ $ponto['rotulo'] }}</span>
            </div>
        @endforeach
    </div>
</section>