<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ficheiro extends Model
{
    protected $fillable = ['documento_id', 'path', 'nome', 'mime', 'tamanho', 'ordem'];

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class);
    }

    public function ehImagem(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }
}