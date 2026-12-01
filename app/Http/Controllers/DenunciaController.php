<?php

namespace App\Http\Controllers;

use App\Models\Denuncia;
use App\Models\Documento;
use Illuminate\Http\Request;

class DenunciaController extends Controller
{
    public function store(Request $request, Documento $documento)
    {
        abort_if($documento->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'motivo'   => 'required|in:' . implode(',', array_keys(Denuncia::MOTIVOS)),
            'detalhes' => 'nullable|string|max:500',
        ], [], ['motivo' => 'motivo', 'detalhes' => 'detalhes']);

        Denuncia::firstOrCreate(
            ['documento_id' => $documento->id, 'user_id' => $request->user()->id],
            ['motivo' => $data['motivo'], 'detalhes' => $data['detalhes'] ?? null, 'estado' => 'aberta']
        );

        return back()->with('success', 'Obrigado. A denúncia foi enviada aos administradores.');
    }
}