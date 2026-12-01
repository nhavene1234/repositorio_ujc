<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('denuncias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('motivo', 20);
            $table->text('detalhes')->nullable();
            $table->string('estado', 20)->default('aberta');
            $table->foreignId('resolvida_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolvida_em')->nullable();
            $table->timestamps();

            $table->unique(['documento_id', 'user_id']); // uma denúncia por pessoa e documento
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denuncias');
    }
};