<?php

namespace App\Http\Controllers;

use App\Models\Ong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class OngController extends Controller
{
    /**
     * Cadastra uma nova ONG (Método que faltava para o seu formulário)
     */
    public function store(Request $request)
    {
        // 1. Validação dos dados (incluindo os campos de localização)
        $request->validate([
            'nome_usuario' => 'required|string|max:255',
            'cpf'          => 'required|string|max:11|unique:ongs,cpf',
            'telefone'     => 'required|string',
            'nome_ong'     => 'required|string|max:255',
            'cnpj'         => 'required|string|max:14|unique:ongs,cnpj',
            'area_atuacao' => 'required|string',
            'descricao'    => 'required|string',
            'cep'          => 'required|string|max:8', // Validando o novo campo
            'estado'       => 'required|string|max:2',
            'cidade'       => 'required|string',
            'email'        => 'required|email|unique:ongs,email',
            'password'     => 'required|string|min:8|confirmed',
        ]);

        try {
            // 2. Criação do registro no banco
            $ong = Ong::create([
                'nome_usuario' => $request->nome_usuario,
                'cpf'          => $request->cpf,
                'telefone'     => $request->telefone,
                'nome_ong'     => $request->nome_ong,
                'cnpj'         => $request->cnpj,
                'area_atuacao' => $request->area_atuacao,
                'descricao'    => $request->descricao,
                'cep'          => $request->cep,    // Salvando o CEP
                'estado'       => $request->estado,
                'cidade'       => $request->cidade,
                'email'        => $request->email,
                'password'     => Hash::make($request->password), // Sempre use Hash para senhas!
                'status'       => true, // Define como ativa por padrão
            ]);

            // Se for uma requisição tradicional (web), redireciona
            if (!$request->wantsJson()) {
                return redirect('/login')->with('sucesso', 'Cadastro realizado com sucesso!');
            }

            return response()->json(['mensagem' => 'ONG cadastrada com sucesso!', 'data' => $ong], 201);

        } catch (\Exception $e) {
            Log::error("Erro ao cadastrar ONG: " . $e->getMessage());
            
            if (!$request->wantsJson()) {
                return back()->withErrors(['erro' => 'Falha ao salvar o cadastro. Verifique os dados.'])->withInput();
            }

            return response()->json(['erro' => 'Erro interno ao processar cadastro.'], 500);
        }
    }

    /**
     * Lista ONGs cadastradas
     */
    public function index()
    {
        try {
            $ongs = Ong::where('status', true)
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json($ongs);
        } catch (\Exception $e) {
            return response()->json(['erro' => 'Erro ao carregar ONGs'], 500);
        }
    }

    /**
     * Mostra perfil completo da ONG
     */
    public function show($id)
    {
        try {
            // Adicionei um check para garantir que a ONG esteja ativa
            $ong = Ong::with(['avaliacoes', 'noticias', 'selos'])
                ->where('status', true)
                ->findOrFail($id);

            return response()->json($ong);
        } catch (\Exception $e) {
            return response()->json(['erro' => 'ONG não encontrada'], 404);
        }
    }

    /**
     * Calcula progresso da meta da ONG
     */
    public function progressoMeta($id)
    {
        try {
            $ong = Ong::findOrFail($id);
            
            // Verifique se o relacionamento doacoesFinanceiras existe no Model Ong
            $arrecadado = $ong->doacoesFinanceiras()
                ->where('status', 'confirmada')
                ->sum('valor');

            $meta = $ong->meta_doacao ?? 0;
            $progresso = ($meta > 0) ? ($arrecadado / $meta) * 100 : 0;

            return response()->json([
                'meta' => (float)$meta,
                'arrecadado' => (float)$arrecadado,
                'progresso' => round($progresso, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json(['erro' => 'Erro ao calcular meta'], 500);
        }
    }
}