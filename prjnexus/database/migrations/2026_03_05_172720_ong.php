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
        Schema::create('ongs', function (Blueprint $table) {
            $table->id(); // ID único da ONG (chave primária)
            
            // Relacionamento com a tabela de usuários (responsável)
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            
            $table->string('nome_ong')->unique(); // Nome da ONG
            $table->string('cnpj', 18)->unique(); // CNPJ da ONG
            $table->text('descricao'); // Descrição da ONG e sua missão
            $table->string('area_atuacao'); // Área de atuação
            
            // NOVOS CAMPOS ADICIONADOS PARA O FUNCIONAMENTO DO CADASTRO:
            $table->string('cep', 8); // CEP da ONG (8 caracteres)
            $table->string('cidade'); // Cidade onde a ONG atua
            $table->string('estado', 2); // Estado (UF)
            
            $table->string('logo')->nullable(); // Caminho da logo
            $table->string('instagram')->nullable(); // Link social
            $table->string('pix')->nullable(); // Chave PIX
            $table->decimal('meta_doacao', 10, 2)->nullable(); // Meta financeira
            
            $table->boolean('verificada')->default(false); // Verificação pela plataforma
            $table->boolean('status')->default(true); // Se a ONG está ativa para visualização
            
            // CAMPO DE FLUXO DE APROVAÇÃO (Usado no AuthController)
            $table->enum('aprovacao', ['pendente', 'aprovada', 'reprovada'])->default('pendente');

            // Índices para performance
            $table->index('verificada');
            $table->index('status');
            $table->index('aprovacao');

            $table->timestamps(); // created_at e updated_at
            $table->softDeletes(); // Exclusão lógica (safety delete)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ongs'); // Apaga a tabela ongs
    }
};