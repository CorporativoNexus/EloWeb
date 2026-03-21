<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela favoritos
     *
     * Esta tabela registra quais ONGs um usuário marcou como favoritas.
     * Representa um relacionamento muitos-para-muitos entre usuários e ONGs.
     */
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {

            $table->id();

            // Usuário que marcou a ONG como favorita
            $table->foreignId('usuario_id')
            ->constrained('usuarios')
            ->onDelete('cascade');

            // ONG marcada como favorita
            $table->foreignId('ong_id')
            ->constrained('ongs')
            ->onDelete('cascade');

            $table->timestamps();

            // Impede que o usuário favorite a mesma ONG duas vezes
            $table->unique(['usuario_id','ong_id']);

        });
    }

    /**
     * Remove a tabela caso a migration seja revertida
     */
    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};