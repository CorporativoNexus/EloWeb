<?php

namespace App\Http\Controllers;

use App\Models\DoacaoFisica;
use Illuminate\Http\Request;

class DoacaoFisicaController extends Controller
{

    /**
     * Lista doações físicas
     */
    public function index()
    {

        return DoacaoFisica::orderBy('created_at','desc')
        ->paginate(10);

    }

    /**
     * Registra nova doação física
     */
    public function store(Request $request)
    {

        $request->validate([
            'usuario_id'=>'required',
            'ong_id'=>'required',
            'tipo_item'=>'required'
        ]);

        return DoacaoFisica::create($request->all());

    }

}