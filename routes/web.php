<?php

use App\Http\Controllers\Admin\CursoController;
use App\Http\Controllers\Admin\DenunciaController as AdminDenunciaController;
use App\Http\Controllers\Admin\EstatisticasController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DenunciaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\FicheiroController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));
Route::view('/termos', 'termos')->name('termos');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        $docs = auth()->user()->documentos()->latest()->get();

        return view('dashboard', [
            'docs'           => $docs,
            'totalDownloads' => $docs->sum('downloads'),
            'usadoKB'        => (int) $docs->sum('tamanho'),
            'limiteKB'       => DocumentoController::MAX_TOTAL_MB * 1024,
        ]);
    })->middleware('verified')->name('dashboard');

    Route::resource('documentos', DocumentoController::class);
    Route::post('documentos/{documento}/denunciar', [DenunciaController::class, 'store'])
        ->middleware('throttle:10,1')->name('denuncias.store');

    Route::get('ficheiros/{ficheiro}', [FicheiroController::class, 'ver'])->name('ficheiros.ver');
    Route::get('ficheiros/{ficheiro}/baixar', [FicheiroController::class, 'baixar'])->name('ficheiros.baixar');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::delete('users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('estatisticas', [EstatisticasController::class, 'index'])->name('estatisticas');
    Route::resource('cursos', CursoController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('denuncias', [AdminDenunciaController::class, 'index'])->name('denuncias.index');
    Route::patch('denuncias/{denuncia}', [AdminDenunciaController::class, 'update'])->name('denuncias.update');
});

require __DIR__ . '/auth.php';