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

            // Quem fez a denúncia
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade'); // precisa estar cadastrado para denunciar // garante que toda denúncia tenha um autor válido

            // Alvo da denúncia
            $table->foreignId('usuario_alvo_id')->nullable()->constrained('usuarios')->nullOnDelete(); // alvo opcional caso a denúncia seja contra um usuário // se o alvo for apagado a denúncia continua
            $table->foreignId('ong_alvo_id')->nullable()->constrained('ongs')->nullOnDelete(); // alvo opcional caso a denúncia seja contra uma ONG // se a ONG for apagada a denúncia continua

            $table->string('motivo'); // Ex: spam, conteúdo impróprio, fraude
            $table->text('descricao')->nullable(); // descrição detalhada
            $table->enum('status', ['pendente', 'aprovada', 'rejeitada'])->default('pendente'); // status da denúncia
            $table->index('status'); // índice para filtrar denúncias por status // melhora a análise pelo admin
            $table->timestamps();
            $table->softDeletes(); // exclusão lógica da denúncia // mantém histórico administrativo
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denuncias');
    }
};