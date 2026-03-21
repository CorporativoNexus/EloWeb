<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // tabela de selos
        Schema::create('selos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->string('imagem')->nullable();
            $table->timestamps();
        });

        // tabela pivot ONG <-> selo , Pivo usado para MUitos para Muitos.
        Schema::create('ong_selo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ong_id')->constrained('ongs')->onDelete('cascade');
            $table->foreignId('selo_id')->constrained('selos')->onDelete('cascade');
            $table->unique(['ong_id', 'selo_id']); // impede selo duplicado para a mesma ONG // garante que a ONG não receba o mesmo selo duas vezes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ong_selo');
        Schema::dropIfExists('selos');
    }
};