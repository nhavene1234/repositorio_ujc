<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('titulo');
            $table->enum('tipo', ['exame', 'teste', 'ficha']);
            $table->string('cadeira');
            $table->string('curso')->nullable();
            $table->year('ano');
            $table->text('descricao')->nullable();
            $table->string('ficheiro_path');
            $table->string('ficheiro_nome');
            $table->string('mime', 50);
            $table->unsignedInteger('tamanho'); // em KB
            $table->unsignedInteger('downloads')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};