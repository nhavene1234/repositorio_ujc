<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'totalUsers'     => User::count(),
            'totalDocs'      => Documento::count(),
            'totalDownloads' => Documento::sum('downloads'),
            'totalMB'        => round(Documento::sum('tamanho') / 1024, 2),
            'docs'  => Documento::with('user')->latest()->paginate(15, ['*'], 'docs')->withQueryString(),
            'users' => User::withCount('documentos')->latest()->paginate(15, ['*'], 'users')->withQueryString(),
        ]);
    }

    public function destroyUser(User $user)
    {
        abort_if($user->is_admin, 403, 'Não podes apagar um administrador.');

        // Apaga primeiro os ficheiros do disco, senão ficam órfãos
        foreach ($user->documentos as $doc) {
            $doc->apagarFicheirosDoDisco();
        }

        $user->delete(); // os registos dos documentos saem em cascata

        return back()->with('success', 'Utilizador e respectivos documentos removidos.');
    }
}