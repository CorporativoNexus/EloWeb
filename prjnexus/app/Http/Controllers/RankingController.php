<?php

namespace App\Http\Controllers;

use App\Models\Ong;

class RankingController extends Controller
{

    /**
     * Ranking das ONGs mais apoiadas
     */
    public function ranking()
    {

        $ranking = Ong::withSum('doacoesFinanceiras','valor')
        ->orderByDesc('doacoes_financeiras_sum_valor')
        ->limit(10)
        ->get();

        return response()->json($ranking);

    }

}