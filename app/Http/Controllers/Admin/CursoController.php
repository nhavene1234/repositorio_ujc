<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CursoController extends Controller
{
    public function index()
    {
        return view('admin.cursos', [
            'cursos' => Curso::withCount('documentos')->orderBy('sigla')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['sigla' => mb_strtoupper(trim((string) $request->sigla))]);

        $data = $request->validate([
            'sigla' => 'required|string|max:20|unique:cursos,sigla',
            'nome'  => 'nullable|string|max:120',
        ]);

        Curso::create($data);

        return back()->with('success', 'Curso adicionado.');
    }

    public function update(Request $request, Curso $curso)
    {
        $request->merge(['sigla' => mb_strtoupper(trim((string) $request->sigla))]);

        $data = $request->validate([
            'sigla' => ['required', 'string', 'max:20', Rule::unique('cursos', 'sigla')->ignore($curso)],
            'nome'  => 'nullable|string|max:120',
        ]);

        $curso->update($data);

        return back()->with('success', 'Curso actualizado.');
    }

    public function destroy(Curso $curso)
    {
        if ($curso->documentos()->exists()) {
            return back()->withErrors(['curso' => 'Este curso tem documentos. Muda o curso desses documentos antes de o apagar.']);
        }

        $curso->delete();

        return back()->with('success', 'Curso apagado.');
    }
}