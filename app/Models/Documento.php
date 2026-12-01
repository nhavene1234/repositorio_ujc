<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Documento extends Model
{
    protected $fillable = [
        'user_id',
        'curso_id',
        'titulo',
        'tipo',
        'cadeira',
        'ano',
        'semestre',
        'descricao',
        'tamanho', // total de todos os ficheiros, em KB
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    public function ficheiros(): HasMany
    {
        return $this->hasMany(Ficheiro::class)->orderBy('ordem')->orderBy('id');
    }
    public function denuncias(): HasMany
{
    return $this->hasMany(Denuncia::class);
}

    public function apagarFicheirosDoDisco(): void
    {
        foreach ($this->ficheiros as $ficheiro) {
            Storage::delete($ficheiro->path);
        }
    }

    public static function tamanhoLegivel(int|float $kb): string
    {
        if ($kb >= 1048576) {
            return number_format($kb / 1048576, 2, ',', ' ') . ' GB';
        }
        if ($kb >= 1024) {
            return number_format($kb / 1024, 1, ',', ' ') . ' MB';
        }

        return number_format($kb, 0, ',', ' ') . ' KB';
    }
}