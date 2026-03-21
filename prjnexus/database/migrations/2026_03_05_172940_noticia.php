<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('resumo')->nullable(); // resumo curto para o feed
            $table->text('conteudo'); // texto completo da notícia
            $table->string('imagem')->nullable(); // foto ilustrativa
            $table->enum('tipo', ['normal', 'emergencia'])->default('normal'); // tipo/urgência
            // Autor ONG
            $table->foreignId('ong_id')->nullable()->constrained('ongs')->nullOnDelete(); // mantém a notícia mesmo se a ONG for removida // apenas remove a referência da ONG
            // Vinculação opcional com doação
            $table->foreignId('doacao_fisica_id')->nullable()->constrained('doacoes_fisicas')->nullOnDelete(); // vincula a notícia a uma doação física específica // nome mais claro e específico da relação
            $table->string('link_externo')->nullable(); // link para fonte externa
            $table->boolean('status')->default(true); // ativa ou não
            $table->integer('views')->default(0); // contador de visualizações
            $table->enum('aprovacao', ['pendente', 'aprovada', 'rejeitada'])->default('pendente'); // admin precisa aprovar
            $table->index('status'); // índice para filtrar notícias ativas // acelera listagens no feed
            $table->index('aprovacao'); // índice para filtrar notícias pendentes, aprovadas e rejeitadas // ajuda no painel do admin
            $table->index('tipo'); // índice para filtrar notícias normais e emergenciais // melhora consultas por urgência
            $table->timestamps();
            $table->softDeletes(); // exclusão lógica da notícia // permite ocultar sem apagar definitivamente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};