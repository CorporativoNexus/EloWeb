<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Ong;

class PerfilController extends Controller
{
    public function usuario($id)
    {
        $usuario = Usuario::with([
            'doacoesFisicas',
            'doacoesFinanceiras',
            'avaliacoes',
            'ongsFavoritas'
        ])->find($id);

        return response()->json($usuario);
    }

    public function ong($id)
    {
        $ong = Ong::with([
            'noticias',
            'avaliacoes',
            'selos',
            'doacoesFisicas',
            'doacoesFinanceiras'
        ])->find($id);

        return response()->json($ong);
    }
}