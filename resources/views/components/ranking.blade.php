@props(['titulo', 'linhas', 'unidade' => ''])

@php $max = max(1, collect($linhas)->max('valor') ?? 0); @endphp

<section class="uj-cartao">
    <h2>{{ $titulo }}</h2>

    @if (collect($linhas)->isEmpty())
        <p class="uj-cartao-sub">Ainda sem dados.</p>
    @else
        <div class="uj-ranking">
            @foreach ($linhas as $linha)
                <div>
                    <div class="uj-rank-topo">
                        <span class="uj-rank-nome">{{ $linha['rotulo'] }}</span>
                        <strong>{{ $linha['valor'] }} {{ $unidade }}</strong>
                    </div>
                    <div class="uj-barra"><span style="width: {{ round($linha['valor'] / $max * 100) }}%"></span></div>
                </div>
            @endforeach
        </div>
    @endif
</section>