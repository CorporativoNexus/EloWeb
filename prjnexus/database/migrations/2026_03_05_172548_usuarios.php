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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome_usuario');
            $table->string('email')->unique();
            $table->string('cpf', 14)->unique();
            $table->string('password');
            $table->string('telefone', 20)->unique();
            
            // ADICIONADO: Campos de localização que seus controllers já utilizam
            $table->string('cidade', 100)->nullable(); 
            $table->string('estado', 2)->nullable(); 

            // Define o tipo de acesso (usuario comum, admin ou dono de ONG)
            $table->enum('tipo_usuario', ['usuario', 'admin', 'responsavel_ong'])->default('usuario');
            
            $table->string('foto')->nullable(); 
            $table->rememberToken(); 
            
            // Índice para otimizar buscas por tipo de perfil
            $table->index('tipo_usuario'); 
            
            $table->timestamps();
            $table->softDeletes(); // Permite exclusão lógica (sem apagar do banco)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};