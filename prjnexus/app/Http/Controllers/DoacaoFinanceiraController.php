<?php

namespace App\Http\Controllers;

use App\Models\DoacaoFinanceira;
use Illuminate\Http\Request;

class DoacaoFinanceiraController extends Controller
{

    /**
     * Lista doações financeiras
     */
    public function index()
    {

        return DoacaoFinanceira::orderBy('created_at','desc')
        ->paginate(10);

    }

    /**
     * Registra nova doação financeira
     */
    public function store(Request $request)
    {

        $request->validate([
            'usuario_id'=>'required',
            'ong_id'=>'required',
            'valor'=>'required'
        ]);

        return DoacaoFinanceira::create($request->all());

    }

}