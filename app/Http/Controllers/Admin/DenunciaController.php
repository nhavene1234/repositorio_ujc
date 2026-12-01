<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denuncia;
use Illuminate\Http\Request;

class DenunciaController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->input('estado') === 'resolvidas' ? 'resolvida' : 'aberta';

        $denuncias = Denuncia::with(['documento.user', 'user'])
            ->where('estado', $estado)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.denuncias', compact('denuncias', 'estado'));
    }

    public function update(Request $request, Denuncia $denuncia)
    {
        $request->validate(['acao' => 'required|in:manter,apagar']);

        $documento = $denuncia->documento;

        if ($request->acao === 'apagar' && $documento) {
            $documento->load('ficheiros');
            $documento->apagarFicheirosDoDisco();
            $documento->delete(); // as denúncias deste documento saem em cascata

            return back()->with('success', 'Documento apagado.');
        }

        // manter: resolve todas as denúncias abertas deste documento
        Denuncia::where('documento_id', $denuncia->documento_id)
            ->where('estado', 'aberta')
            ->update([
                'estado'        => 'resolvida',
                'resolvida_por' => $request->user()->id,
                'resolvida_em'  => now(),
            ]);

        return back()->with('success', 'Denúncias resolvidas. O documento foi mantido.');
    }
}