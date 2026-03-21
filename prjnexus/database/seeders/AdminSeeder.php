<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'nome_usuario' => 'Administrador PTCC',
            'email' => 'admin@ptcc.com',
            'cpf' => '00000000000',
            'telefone' => '11999999999',
            'password' => Hash::make('123456'),
            'tipo_usuario' => 'admin'
        ]);
    }
} // ADM automatico 