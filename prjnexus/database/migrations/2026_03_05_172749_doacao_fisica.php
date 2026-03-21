<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{



    public function up(): void
    {
        Schema::create('doacoes_fisicas', function (Blueprint $table) {
            $table->id(); // ID único da doação

            // RELAÇÃO COM USUÁRIO
            // Define qual usuário fez a doação
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            // RELAÇÃO COM ONG
            // Define para qual ONG a doação foi destinada
            $table->foreignId('ong_id')->constrained('ongs')->onDelete('cascade');

            $table->string('tipo_item'); // Exemplo: roupa, alimento, brinquedo
            $table->integer('quantidade_item'); // Quantidade do item
            $table->text('descricao_item')->nullable(); // Descrição opcional

            // STATUS DA DOAÇÃO
            $table->enum('status_item', ['pendente', 'aprovada', 'cancelada'])->default('pendente'); //enum significa (so presta esses valores, padrao "pendente")
            $table->index('status_item'); // índice para filtrar status da doação física // melhora listagens de pendentes, aprovadas e canceladas

            $table->timestamps();
        });
    }

   
    
    public function down(): void
    {
        Schema::dropIfExists('doacoes_fisicas');
    }
};