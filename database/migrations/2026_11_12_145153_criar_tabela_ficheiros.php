<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ficheiros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('nome');
            $table->string('mime', 50);
            $table->unsignedInteger('tamanho'); // em KB
            $table->unsignedTinyInteger('ordem')->default(0);
            $table->timestamps();
        });

        // O ficheiro que cada documento já tinha passa para a nova tabela
        DB::table('documentos')->orderBy('id')->each(function ($d) {
            DB::table('ficheiros')->insert([
                'documento_id' => $d->id,
                'path'         => $d->ficheiro_path,
                'nome'         => $d->ficheiro_nome,
                'mime'         => $d->mime,
                'tamanho'      => $d->tamanho,
                'ordem'        => 0,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        });

        Schema::table('documentos', function (Blueprint $table) {
            $table->dropColumn(['ficheiro_path', 'ficheiro_nome', 'mime']);
        });
    }

    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->string('ficheiro_path')->nullable();
            $table->string('ficheiro_nome')->nullable();
            $table->string('mime', 50)->nullable();
        });

        Schema::dropIfExists('ficheiros');
    }
};