<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curso extends Model
{
    protected $fillable = ['sigla', 'nome'];

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    // "ETSI (Nome completo)" ou só "ETSI" se não tiver nome
    public function getRotuloAttribute(): string
    {
        return $this->nome ? "{$this->sigla} ({$this->nome})" : $this->sigla;
    }
}