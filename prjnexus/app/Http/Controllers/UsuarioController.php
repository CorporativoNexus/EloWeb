<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UsuarioController extends Controller
{
    /**
     * Lista todos os usuários cadastrados (Útil para o Admin)
     */
    public function index()
    {
        try {
            $usuarios = Usuario::orderBy('created_at', 'desc')->paginate(10);
            return response()->json($usuarios);
        } catch (\Exception $e) {
            Log::error("Erro ao listar usuários: " . $e->getMessage());
            return response()->json(['erro' => 'Erro ao listar usuários'], 500);
        }
    }

    /**
     * Cadastra novo usuário comum (Pessoa Física)
     */
    public function store(Request $request)
    {
        // 1. Validação com os novos campos de cidade e estado
        $regras = [
            'nome_usuario' => 'required|string|min:3|max:255',
            'email'        => 'required|email|unique:usuarios,email',
            'cpf'          => 'required|unique:usuarios,cpf',
            'telefone'     => 'required|min:10',
            'cidade'       => 'required|string|max:100',
            'estado'       => 'required|string|size:2',
            'password'     => 'required|min:6|confirmed'
        ];

        $mensagens = [
            'nome_usuario.required' => 'O nome completo é obrigatório.',
            'email.required'        => 'O e-mail é obrigatório.',
            'email.unique'          => 'Este e-mail já está em uso.',
            'cpf.required'          => 'O CPF é obrigatório.',
            'cpf.unique'            => 'Este CPF já está cadastrado.',
            'cidade.required'       => 'Selecione uma cidade.',
            'estado.required'       => 'O estado é obrigatório.',
            'password.required'     => 'A senha é obrigatória.',
            'password.min'          => 'A senha deve ter pelo menos 6 caracteres.',
            'password.confirmed'    => 'A confirmação de senha não confere.'
        ];

        $request->validate($regras, $mensagens);

        try {
            // 2. Criação do registro - Agora com cidade e estado
            $usuario = Usuario::create([
                'nome_usuario' => $request->nome_usuario,
                'email'        => $request->email,
                'cpf'          => $request->cpf,
                'telefone'     => $request->telefone,
                'cidade'       => $request->cidade,
                'estado'       => $request->estado,
                'password'     => Hash::make($request->password), // Hash automático via Model ou Manual
                'tipo_usuario' => 'usuario' // Força ser 'usuario' comum para segurança
            ]);

            // 3. Resposta para API
            if ($request->wantsJson()) {
                return response()->json([
                    'mensagem' => 'Usuário criado com sucesso!',
                    'usuario'  => $usuario
                ], 201);
            }

            // 4. Resposta para Web (Blade)
            return redirect('/login/usuario')->with('success', 'Cadastro realizado com sucesso! Faça seu login.');

        } catch (\Exception $e) {
            Log::error("Erro ao cadastrar usuário: " . $e->getMessage());
            
            if ($request->wantsJson()) {
                return response()->json([
                    'erro' => 'Erro ao processar cadastro',
                    'detalhes' => $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['erro' => 'Ocorreu um erro técnico ao salvar seus dados.'])
                ->withInput();
        }
    }

    /**
     * Mostra o perfil detalhado de um usuário
     */
    public function show($id)
    {
        try {
            // Carrega o usuário com suas relações para evitar múltiplas consultas ao banco
            $usuario = Usuario::with([
                'doacoesFisicas',
                'doacoesFinanceiras',
                'avaliacoes'
            ])->findOrFail($id);

            return response()->json($usuario);

        } catch (\Exception $e) {
            return response()->json(['erro' => 'Usuário não encontrado'], 404);
        }
    }
}