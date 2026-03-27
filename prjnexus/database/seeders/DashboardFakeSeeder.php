<?php

namespace Database\Seeders;

use App\Models\Ong;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DashboardFakeSeeder extends Seeder
{
    public function run()
    {
        // começa com poucos e cresce ao longo dos meses
        $usuariosPorMes = 5;

        for ($i = 5; $i >= 0; $i--) {

            $dataBase = Carbon::now()->subMonths($i);

            for ($u = 0; $u < $usuariosPorMes; $u++) {

                $usuario = Usuario::create([
                    'nome_usuario' => fake()->name(),
                    'email' => fake()->unique()->safeEmail(),
                    'telefone' => fake()->phoneNumber(),
                    'tipo_usuario' => fake()->randomElement(['usuario', 'responsavel_ong']),
                    'password' => Hash::make('123456'),
                    'created_at' => $dataBase->copy()->addDays(rand(0, 28)),
                    'updated_at' => now()
                ]);

                // cria ONG para alguns usuários
                if (rand(0, 1)) {
                    Ong::create([
                        'usuario_id' => $usuario->id,
                        'nome_ong' => fake()->company(),
                        'cnpj' => fake()->unique()->numerify('##.###.###/####-##'),
                        'area_atuacao' => fake()->randomElement(['Saúde', 'Educação', 'Meio Ambiente']),
                        'cidade' => fake()->city(),
                        'cep' => fake()->numerify('########'),
                        'estado' => fake()->stateAbbr(),
                        'descricao' => fake()->text(),
                        'aprovacao' => fake()->randomElement(['aprovada', 'pendente']),
                        'created_at' => $dataBase->copy()->addDays(rand(0, 28)),
                        'updated_at' => now()
                    ]);
                }
            }

            // crescimento progressivo 📈
            $usuariosPorMes += rand(3, 8);
        }
    }
}