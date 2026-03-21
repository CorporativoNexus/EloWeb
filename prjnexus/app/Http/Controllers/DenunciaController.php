<?php

namespace App\Http\Controllers;

use App\Models\Denuncia;
use Illuminate\Http\Request;

class DenunciaController extends Controller
{

    /**
     * Registrar denúncia
     */
    public function store(Request $request)
    {

        $request->validate([
            'usuario_id'=>'required',
            'motivo'=>'required'
        ]);

        return Denuncia::create($request->all());

    }

}