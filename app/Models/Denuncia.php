<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Denuncia extends Model
{
    public const MOTIVOS = [
        'direitos'  => 'Material protegido ou sem autorização',
        'improprio' => 'Conteúdo impróprio ou ofensivo',
        'duplicado' => 'Documento repetido',
        'errado'    => 'Informação errada (curso, cadeira ou ano)',
        'outro'     => 'Outro motivo',
    ];

    protected $fillable = [
        'documento_id', 'user_id', 'motivo', 'detalhes', 'estado', 'resolvida_por', 'resolvida_em',
    ];

    protected function casts(): array
    {
        return ['resolvida_em' => 'datetime'];
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMotivoRotuloAttribute(): string
    {
        return self::MOTIVOS[$this->motivo] ?? $this->motivo;
    }
}