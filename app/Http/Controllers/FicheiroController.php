<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Ficheiro;
use Illuminate\Support\Facades\Storage;

class FicheiroController extends Controller
{
    public function ver(Ficheiro $ficheiro)
    {
        return Storage::response($ficheiro->path, $ficheiro->nome, [
            'Content-Type' => $ficheiro->mime,
        ]);
    }

    public function baixar(Ficheiro $ficheiro)
    {
        Documento::whereKey($ficheiro->documento_id)->increment('downloads');

        return Storage::download($ficheiro->path, $ficheiro->nome);
    }
}