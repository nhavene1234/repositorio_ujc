<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('sigla', 20)->unique();
            $table->string('nome', 120)->nullable();
            $table->timestamps();
        });

        Schema::table('documentos', function (Blueprint $table) {
            $table->foreignId('curso_id')->nullable()->after('tipo')->constrained('cursos')->restrictOnDelete();
            $table->unsignedTinyInteger('semestre')->nullable()->after('ano');
        });

        // Os cursos que já estavam escritos à mão passam para a nova tabela
        foreach (DB::table('documentos')->whereNotNull('curso')->distinct()->pluck('curso') as $texto) {
            $sigla = mb_strtoupper(mb_substr(trim($texto), 0, 20));
            if ($sigla === '') {
                continue;
            }

            $existente = DB::table('cursos')->where('sigla', $sigla)->first();
            $id = $existente
                ? $existente->id
                : DB::table('cursos')->insertGetId(['sigla' => $sigla, 'created_at' => now(), 'updated_at' => now()]);

            DB::table('documentos')->where('curso', $texto)->update(['curso_id' => $id]);
        }

        Schema::table('documentos', function (Blueprint $table) {
            $table->dropColumn('curso');
        });
    }

    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->string('curso')->nullable();
        });

        foreach (DB::table('cursos')->get() as $curso) {
            DB::table('documentos')->where('curso_id', $curso->id)->update(['curso' => $curso->sigla]);
        }

        Schema::table('documentos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('curso_id');
            $table->dropColumn('semestre');
        });

        Schema::dropIfExists('cursos');
    }
};