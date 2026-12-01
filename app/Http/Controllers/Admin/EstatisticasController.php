<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Denuncia;
use App\Models\Documento;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EstatisticasController extends Controller
{
    public function index()
    {
        $desde = now()->subDays(30);
        $totalUsers = User::count();
        $partilhadores = User::whereHas('documentos')->count();
        $tipos = ['exame' => 'Exames', 'teste' => 'Testes', 'ficha' => 'Fichas'];

        return view('admin.estatisticas', [
            'totalUsers'       => $totalUsers,
            'novosUsers'       => User::where('created_at', '>=', $desde)->count(),
            'totalDocs'        => Documento::count(),
            'novosDocs'        => Documento::where('created_at', '>=', $desde)->count(),
            'downloads'        => (int) Documento::sum('downloads'),
            'espacoKB'         => (int) Documento::sum('tamanho'),
            'denunciasAbertas' => Denuncia::where('estado', 'aberta')->count(),
            'partilhadores'    => $partilhadores,
            'percPartilham'    => $totalUsers ? round($partilhadores / $totalUsers * 100) : 0,

            'serieUsers' => $this->porSemana(User::class),
            'serieDocs'  => $this->porSemana(Documento::class),

            'topDocs' => Documento::with('curso')->where('downloads', '>', 0)
                ->orderByDesc('downloads')->limit(10)->get()
                ->map(fn ($d) => [
                    'rotulo' => $d->titulo . ($d->curso ? " ({$d->curso->sigla})" : ''),
                    'valor'  => $d->downloads,
                ])->all(),

            'topCadeiras' => Documento::select('cadeira', DB::raw('sum(downloads) as total'))
                ->groupBy('cadeira')->orderByDesc('total')->limit(10)->get()
                ->filter(fn ($r) => (int) $r->total > 0)
                ->map(fn ($r) => ['rotulo' => $r->cadeira, 'valor' => (int) $r->total])
                ->values()->all(),

            'docsPorCurso' => Curso::withCount('documentos')->orderByDesc('documentos_count')->get()
                ->map(fn ($c) => ['rotulo' => $c->sigla, 'valor' => $c->documentos_count])->all(),

            'downloadsPorCurso' => Curso::withSum('documentos as total_downloads', 'downloads')->get()
                ->sortByDesc('total_downloads')
                ->map(fn ($c) => ['rotulo' => $c->sigla, 'valor' => (int) $c->total_downloads])
                ->values()->all(),

            'porTipo' => Documento::select('tipo', DB::raw('count(*) as total'))->groupBy('tipo')->get()
                ->map(fn ($r) => ['rotulo' => $tipos[$r->tipo] ?? $r->tipo, 'valor' => (int) $r->total])->all(),

            'porAno' => Documento::select('ano', DB::raw('count(*) as total'))->groupBy('ano')
                ->orderByDesc('ano')->limit(10)->get()
                ->map(fn ($r) => ['rotulo' => (string) $r->ano, 'valor' => (int) $r->total])->all(),

            'topPartilha' => User::withCount('documentos')->whereHas('documentos')
                ->orderByDesc('documentos_count')->limit(10)->get()
                ->map(fn ($u) => ['rotulo' => $u->name, 'valor' => $u->documentos_count])->all(),
        ]);
    }

    private function porSemana(string $modelo, int $semanas = 12): array
    {
        $inicio = now()->subWeeks($semanas - 1)->startOfWeek();

        $contagem = $modelo::where('created_at', '>=', $inicio)
            ->pluck('created_at')
            ->groupBy(fn ($data) => Carbon::parse($data)->startOfWeek()->format('Y-m-d'))
            ->map->count();

        $serie = [];
        for ($i = 0; $i < $semanas; $i++) {
            $dia = $inicio->copy()->addWeeks($i);
            $serie[] = ['rotulo' => $dia->format('d/m'), 'valor' => $contagem[$dia->format('Y-m-d')] ?? 0];
        }

        return $serie;
    }
}