<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();

            // Quem fez a avaliação (usuário)
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            // ONG avaliada
            $table->foreignId('ong_id')->constrained('ongs')->onDelete('cascade');

            // Nota de 0 a 5
            $table->tinyInteger('nota')->default(0);

            // Comentário opcional
            $table->text('comentario')->nullable();

            $table->unique(['usuario_id', 'ong_id']); // impede avaliação duplicada do mesmo usuário para a mesma ONG // garante uma avaliação por usuário em cada ONG

            $table->timestamps();
            $table->softDeletes(); // exclusão lógica da avaliação // preserva histórico caso precise ocultar a avaliação
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};