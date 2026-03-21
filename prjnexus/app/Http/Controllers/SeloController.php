<?php

namespace App\Http\Controllers;

use App\Models\Selo;
use App\Models\Ong;
use Illuminate\Http\Request;

class SeloController extends Controller
{

    /**
     * Lista todos os selos disponíveis no sistema.
     * Utilizado para exibir selos existentes ou para seleção pelo admin.
     */
    public function index()
    {

        try {

            $selos = Selo::orderBy('created_at','desc')->get();

            return response()->json($selos);

        } catch (\Exception $e) {

            return response()->json([
                'erro' => 'Erro ao listar selos'
            ],500);

        }

    }

    /**
     * Cria um novo selo.
     * Normalmente utilizado por administradores da plataforma.
     */
    public function store(Request $request)
    {

        $request->validate([
            'nome' => 'required|max:255',
            'descricao' => 'nullable',
            'imagem' => 'nullable'
        ]);

        try {

            $selo = Selo::create($request->all());

            return response()->json($selo,201);

        } catch (\Exception $e) {

            return response()->json([
                'erro' => 'Erro ao criar selo'
            ],500);

        }

    }

    /**
     * Vincula um selo a uma ONG.
     * Isso utiliza a tabela pivot ong_selo.
     */
    public function vincularSelo(Request $request)
    {

        $request->validate([
            'ong_id' => 'required',
            'selo_id' => 'required'
        ]);

        try {

            $ong = Ong::findOrFail($request->ong_id);

            // Associa o selo à ONG
            $ong->selos()->attach($request->selo_id);

            return response()->json([
                'mensagem' => 'Selo vinculado à ONG com sucesso'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'erro' => 'Erro ao vincular selo'
            ],500);

        }

    }

    /**
     * Lista os selos vinculados a uma ONG específica.
     */
    public function selosDaOng($ongId)
    {

        try {

            $ong = Ong::with('selos')->findOrFail($ongId);

            return response()->json($ong->selos);

        } catch (\Exception $e) {

            return response()->json([
                'erro' => 'ONG não encontrada'
            ],404);

        }

    }

}