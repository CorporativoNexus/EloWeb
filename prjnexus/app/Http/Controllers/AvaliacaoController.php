<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use Illuminate\Http\Request;

class AvaliacaoController extends Controller
{

    /**
     * Registra avaliação de ONG
     */
    public function store(Request $request)
    {

        $request->validate([
            'usuario_id'=>'required',
            'ong_id'=>'required',
            'nota'=>'required|min:1|max:5'
        ]);

        return Avaliacao::create($request->all());

    }

}