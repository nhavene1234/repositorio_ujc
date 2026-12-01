<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\User;

class DocumentoPolicy
{
    public function update(User $user, Documento $documento): bool
    {
        return $user->is_admin || $user->id === $documento->user_id;
    }

    public function delete(User $user, Documento $documento): bool
    {
        return $user->is_admin || $user->id === $documento->user_id;
    }
}