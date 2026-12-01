<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    const MAX_KB = 20480;        // 20 MB por ficheiro
    const MAX_FICHEIROS = 10;    // ficheiros por documento
    const MAX_ENVIO_MB = 50;     // total por envio
    const MAX_POR_DIA = 10;      // documentos por dia
    const MAX_TOTAL_MB = 2048;   // 2 GB por utilizador

    const ORDENACOES = [
        'recentes' => 'Mais recentes',
        'antigos'  => 'Mais antigos',
        'baixados' => 'Mais baixados',
        'ano'      => 'Ano (mais recente)',
        'titulo'   => 'Título (A a Z)',
    ];

    private const ATRIBUTOS = [
        'titulo'      => 'título',
        'curso_id'    => 'curso',
        'cadeira'     => 'cadeira',
        'ano'         => 'ano',
        'semestre'    => 'semestre',
        'descricao'   => 'descrição',
        'ficheiros'   => 'ficheiros',
        'ficheiros.*' => 'ficheiro',
        'confirmo'    => 'confirmação',
    ];

    public function index(Request $request)
    {
        $ordenar = $request->input('ordenar', 'recentes');
        if (! array_key_exists($ordenar, self::ORDENACOES)) {
            $ordenar = 'recentes';
        }

        $query = Documento::with(['user', 'curso', 'ficheiros'])
            ->when($request->tipo, fn ($q, $v) => $q->where('tipo', $v))
            ->when($request->curso, fn ($q, $v) => $q->where('curso_id', $v))
            ->when($request->ano, fn ($q, $v) => $q->where('ano', $v))
            ->when($request->cadeira, function ($q, $v) {
                $op = $q->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

                $q->where(fn ($q) => $q
                    ->where('cadeira', $op, "%$v%")
                    ->orWhere('titulo', $op, "%$v%")
                    ->orWhereHas('curso', fn ($c) => $c
                        ->where('sigla', $op, "%$v%")
                        ->orWhere('nome', $op, "%$v%")));
            });

        match ($ordenar) {
            'antigos'  => $query->oldest(),
            'baixados' => $query->orderByDesc('downloads')->latest(),
            'ano'      => $query->orderByDesc('ano')->latest(),
            'titulo'   => $query->orderBy('titulo'),
            default    => $query->latest(),
        };

        return view('documentos.index', [
            'docs'       => $query->paginate(12)->withQueryString(),
            'cursos'     => Curso::orderBy('sigla')->get(),
            'ordenacoes' => self::ORDENACOES,
            'ordenar'    => $ordenar,
        ]);
    }

    public function create(Request $request)
    {
        $user = $request->user();

        return view('documentos.create', $this->dadosBase() + [
            'usadoKB'  => (int) $user->documentos()->sum('tamanho'),
            'limiteKB' => self::MAX_TOTAL_MB * 1024,
            'hoje'     => $user->documentos()->whereDate('created_at', today())->count(),
            'maxDia'   => self::MAX_POR_DIA,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->regras(true) + ['confirmo' => 'accepted'],
            [],
            self::ATRIBUTOS
        );

        $user = $request->user();
        $ficheiros = $request->file('ficheiros');
        $novoKB = $this->tamanhoKB($ficheiros);

        if ($novoKB > self::MAX_ENVIO_MB * 1024) {
            return back()->withInput()->withErrors(['ficheiros' => 'Cada envio pode ter no máximo ' . self::MAX_ENVIO_MB . ' MB no total.']);
        }

        if ($user->documentos()->whereDate('created_at', today())->count() >= self::MAX_POR_DIA) {
            return back()->withInput()->withErrors(['ficheiros' => 'Atingiste o limite de envios de hoje.']);
        }

        if ((int) $user->documentos()->sum('tamanho') + $novoKB > self::MAX_TOTAL_MB * 1024) {
            return back()->withInput()->withErrors(['ficheiros' => 'Atingiste o teu limite de espaço.']);
        }

        $documento = DB::transaction(function () use ($data, $user, $ficheiros, $novoKB) {
            $documento = Documento::create([
                'user_id'   => $user->id,
                'titulo'    => trim($data['titulo']),
                'tipo'      => $data['tipo'],
                'curso_id'  => $data['curso_id'],
                'cadeira'   => trim($data['cadeira']),
                'ano'       => $data['ano'],
                'semestre'  => $data['semestre'] ?? null,
                'descricao' => $data['descricao'] ?? null,
                'tamanho'   => $novoKB,
            ]);

            $this->guardarFicheiros($documento, $ficheiros, 0);

            return $documento;
        });

        return redirect()->route('documentos.show', $documento)->with('success', 'Documento partilhado!');
    }

    public function show(Documento $documento)
    {
        $documento->load(['user', 'curso', 'ficheiros']);

        return view('documentos.show', compact('documento'));
    }

    public function edit(Documento $documento)
    {
        Gate::authorize('update', $documento);

        return view('documentos.edit', $this->dadosBase() + [
            'documento' => $documento->load('ficheiros'),
        ]);
    }

    public function update(Request $request, Documento $documento)
    {
        Gate::authorize('update', $documento);

        $data = $request->validate(
            $this->regras(false) + ['remover' => 'nullable|array', 'remover.*' => 'integer'],
            [],
            self::ATRIBUTOS
        );

        $documento->load('ficheiros');

        $idsRemover = collect($request->input('remover', []))->map(fn ($id) => (int) $id);
        $removidos = $documento->ficheiros->whereIn('id', $idsRemover->all());
        $novos = $request->file('ficheiros') ?? [];
        $totalFicheiros = $documento->ficheiros->count() - $removidos->count() + count($novos);

        if ($totalFicheiros < 1) {
            return back()->withInput()->withErrors(['ficheiros' => 'O documento tem de ter pelo menos um ficheiro.']);
        }
        if ($totalFicheiros > self::MAX_FICHEIROS) {
            return back()->withInput()->withErrors(['ficheiros' => 'No máximo ' . self::MAX_FICHEIROS . ' ficheiros por documento.']);
        }

        $novoKB = $this->tamanhoKB($novos);
        if ($novoKB > self::MAX_ENVIO_MB * 1024) {
            return back()->withInput()->withErrors(['ficheiros' => 'Cada envio pode ter no máximo ' . self::MAX_ENVIO_MB . ' MB no total.']);
        }

        $totalKB = (int) $documento->ficheiros->sum('tamanho') - (int) $removidos->sum('tamanho') + $novoKB;
        $outrosKB = (int) $documento->user->documentos()->where('id', '!=', $documento->id)->sum('tamanho');
        if ($outrosKB + $totalKB > self::MAX_TOTAL_MB * 1024) {
            return back()->withInput()->withErrors(['ficheiros' => 'Isto ultrapassa o limite de espaço.']);
        }

        DB::transaction(function () use ($documento, $data, $removidos, $novos, $totalKB) {
            foreach ($removidos as $ficheiro) {
                Storage::delete($ficheiro->path);
                $ficheiro->delete();
            }

            $this->guardarFicheiros($documento, $novos, (int) $documento->ficheiros()->max('ordem') + 1);

            $documento->update([
                'titulo'    => trim($data['titulo']),
                'tipo'      => $data['tipo'],
                'curso_id'  => $data['curso_id'],
                'cadeira'   => trim($data['cadeira']),
                'ano'       => $data['ano'],
                'semestre'  => $data['semestre'] ?? null,
                'descricao' => $data['descricao'] ?? null,
                'tamanho'   => $totalKB,
            ]);
        });

        return redirect()->route('documentos.show', $documento)->with('success', 'Alterações guardadas.');
    }

    public function destroy(Documento $documento)
    {
        Gate::authorize('delete', $documento);

        $documento->load('ficheiros');
        $documento->apagarFicheirosDoDisco();
        $documento->delete();

        // se apagou a partir da página do próprio documento, volta à lista
        if (str_contains(url()->previous(), '/documentos/' . $documento->id)) {
            return redirect()->route('documentos.index')->with('success', 'Documento removido.');
        }

        return back()->with('success', 'Documento removido.');
    }

    private function regras(bool $criar): array
    {
        return [
            'titulo'      => 'required|string|max:150',
            'tipo'        => 'required|in:exame,teste,ficha',
            'curso_id'    => 'required|exists:cursos,id',
            'cadeira'     => 'required|string|max:120',
            'ano'         => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'semestre'    => 'nullable|in:1,2',
            'descricao'   => 'nullable|string|max:500',
            'ficheiros'   => ($criar ? 'required' : 'nullable') . '|array|max:' . self::MAX_FICHEIROS,
            'ficheiros.*' => 'file|mimes:pdf,jpg,jpeg,png|max:' . self::MAX_KB,
        ];
    }

    private function dadosBase(): array
    {
        return [
            'cursos'        => Curso::orderBy('sigla')->get(),
            'cadeiras'      => Documento::distinct()->orderBy('cadeira')->pluck('cadeira'),
            'maxMB'         => self::MAX_KB / 1024,
            'maxFicheiros'  => self::MAX_FICHEIROS,
            'maxEnvioMB'    => self::MAX_ENVIO_MB,
        ];
    }

    private function tamanhoKB(array $ficheiros): int
    {
        return (int) ceil(collect($ficheiros)->sum(fn ($f) => $f->getSize()) / 1024);
    }

    private function guardarFicheiros(Documento $documento, array $ficheiros, int $ordemInicial): void
    {
        foreach (array_values($ficheiros) as $i => $ficheiro) {
            $documento->ficheiros()->create([
                'path'    => $ficheiro->store('documentos', 'local'),
                'nome'    => $ficheiro->getClientOriginalName(),
                'mime'    => $ficheiro->getMimeType(),
                'tamanho' => (int) ceil($ficheiro->getSize() / 1024),
                'ordem'   => $ordemInicial + $i,
            ]);
        }
    }
}