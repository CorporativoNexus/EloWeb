<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('doacoes_financeiras', function (Blueprint $table) {
            $table->id(); // ID único da doação financeira

            // RELAÇÃO COM USUÁRIO
            // Define qual usuário fez a doação
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            // RELAÇÃO COM ONG
            // Define para qual ONG a doação foi destinada
            $table->foreignId('ong_id')->constrained('ongs')->onDelete('cascade');

            $table->decimal('valor', 10, 2); // Valor da doação
            $table->string('comprovante')->nullable(); // Caminho do comprovante enviado pelo usuário
            $table->enum('status', ['pendente', 'confirmada', 'cancelada'])->default('pendente'); // status da doação financeira // define se a doação foi confirmada no sistema
            $table->dateTime('data_doacao')->nullable(); // Data e hora da doação // guarda o momento em que a doação foi realizada
            $table->index('status'); // índice para filtrar status da doação financeira // melhora consultas em histórico e painel
            $table->timestamps();
        });
    }

 
    public function down(): void
    {
        Schema::dropIfExists('doacoes_financeiras');
    }
};