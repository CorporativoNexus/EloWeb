<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Ong;
use App\Models\DoacaoFisica;
use App\Models\DoacaoFinanceira;

class ImpactoController extends Controller
{

    /**
     * Painel global de impacto da plataforma
     */
    public function global()
    {

        $totalFinanceiro = DoacaoFinanceira::where('status','confirmada')
        ->sum('valor');

        return response()->json([
            'total_arrecadado'=>$totalFinanceiro,
            'doacoes_fisicas'=>DoacaoFisica::count(),
            'ongs'=>Ong::count(),
            'usuarios'=>Usuario::count()
        ]);

    }

}