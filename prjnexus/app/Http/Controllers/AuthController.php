<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Ong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * EXIBIÇÃO DE TELAS (GET)
     */
    public function mostrarLoginUsuario() { return view('auth.login-usuario'); }
    public function mostrarCadastroUsuario() { return view('auth.cadastro-usuario'); }
    public function mostrarLoginOng() { return view('auth.login-ong'); }
    public function mostrarCadastroOng() { return view('auth.cadastro-ong'); }
    public function mostrarLoginAdmin() { return view('auth.login-admin'); }

    /**
     * LOGIN USUÁRIO COMUM
     */
    public function loginUsuario(Request $request)
    {
        $credenciais = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'A senha é obrigatória.'
        ]);

        if (!Auth::attempt($credenciais)) {
            return back()->withErrors(['erro' => 'E-mail ou senha incorretos.'])->withInput();
        }

        $request->session()->regenerate();
        
        if (Auth::user()->tipo_usuario !== 'usuario') {
            Auth::logout();
            return back()->withErrors(['erro' => 'Acesso negado. Use a área de usuários.'])->withInput();
        }

        return redirect('/usuario/dashboard')->with('success', 'Bem-vindo(a) de volta!');
    }

    /**
     * LOGIN RESPONSÁVEL PELA ONG
     */
    public function loginOng(Request $request)
    {
        $credenciais = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credenciais)) {
            return back()->withErrors(['erro' => 'E-mail ou senha incorretos.'])->withInput();
        }

        $request->session()->regenerate();
        $usuario = Auth::user();

        if ($usuario->tipo_usuario !== 'responsavel_ong') {
            Auth::logout();
            return back()->withErrors(['erro' => 'Acesso negado. Use o login de ONG.'])->withInput();
        }

        $ong = $usuario->ong;
        if (!$ong || $ong->aprovacao !== 'aprovada') {
            Auth::logout();
            $msg = (!$ong) ? 'ONG não encontrada.' : ($ong->aprovacao === 'pendente' ? 'Sua ONG ainda está em análise.' : 'Cadastro reprovado.');
            return back()->withErrors(['erro' => $msg])->withInput();
        }

        return redirect('/ong/dashboard');
    }

    /**
     * LOGIN ADMINISTRADOR
     * Corrigido: Este método não existia e causava o erro BadMethodCallException
     */
    public function loginAdmin(Request $request)
    {
        $credenciais = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credenciais)) {
            return back()->withErrors(['erro' => 'E-mail ou senha incorretos.'])->withInput();
        }

        $request->session()->regenerate();
        $usuario = Auth::user();

        // Verifica se o usuário logado realmente tem o tipo 'admin'
        if ($usuario->tipo_usuario !== 'admin') {
            Auth::logout();
            return back()->withErrors(['erro' => 'Acesso restrito a administradores.'])->withInput();
        }

        return redirect('/admin/dashboard')->with('success', 'Bem-vindo ao painel administrativo.');
    }

    /**
     * CADASTRO USUÁRIO COMUM
     */
    public function cadastrarUsuario(Request $request)
    {
        $dados = $request->validate([
            'nome_usuario' => 'required|string|min:3|max:100',
            'email'        => 'required|email|max:150|unique:usuarios,email',
            'cpf'          => 'required|string|unique:usuarios,cpf', 
            'telefone'     => 'required|string|unique:usuarios,telefone',
            'cidade'       => 'required|string|max:100',
            'estado'       => 'required|string|size:2',
            'password'     => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Este e-mail já possui conta.',
            'cpf.unique'   => 'Este CPF já está cadastrado.',
            'password.confirmed' => 'As senhas não coincidem.'
        ]);

        try {
            Usuario::create([
                'nome_usuario' => $dados['nome_usuario'],
                'email'        => $dados['email'],
                'cpf'          => $dados['cpf'],
                'telefone'     => $dados['telefone'],
                'cidade'       => $dados['cidade'],
                'estado'       => $dados['estado'],
                'password'     => Hash::make($dados['password']),
                'tipo_usuario' => 'usuario'
            ]);

            return redirect('/login/usuario')->with('success', 'Conta criada com sucesso!');
        } catch (\Exception $e) {
            Log::error("Erro Cadastro Usuario: " . $e->getMessage());
            return back()->withErrors(['erro' => 'Erro ao criar conta.'])->withInput();
        }
    }

    /**
     * CADASTRO ONG (COM TRANSAÇÃO)
     */
    public function cadastrarOng(Request $request)
    {
        $dados = $request->validate([
            'nome_usuario' => 'required|string|min:3|max:100',
            'email'        => 'required|email|max:150|unique:usuarios,email',
            'cpf'          => 'required|string|unique:usuarios,cpf',
            'telefone'     => 'required|string|unique:usuarios,telefone',
            'password'     => 'required|string|min:6|confirmed',
            'nome_ong'     => 'required|string|min:3|max:150|unique:ongs,nome_ong',
            'cnpj'         => 'required|string|unique:ongs,cnpj',
            'descricao'    => 'required|string|min:10|max:1000',
            'area_atuacao' => 'required|string|max:100',
            'cep'          => 'required|string|max:8',
            'cidade'       => 'required|string|min:2|max:100',
            'estado'       => 'required|string|size:2',
        ], [
            'email.unique' => 'O e-mail do responsável já está em uso.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'cnpj.unique' => 'Este CNPJ já está cadastrado.',
            'nome_ong.unique' => 'Este nome de ONG já está em uso.',
            'password.confirmed' => 'As senhas não coincidem.',
            'cep.required' => 'O campo CEP é obrigatório.'
        ]);

        try {
            DB::beginTransaction();

            // 1. Cria o usuário responsável (sincronizado com os campos de localização)
            $usuario = Usuario::create([
                'nome_usuario' => $dados['nome_usuario'],
                'email'        => $dados['email'],
                'cpf'          => $dados['cpf'],
                'telefone'     => $dados['telefone'],
                'cidade'       => $dados['cidade'],
                'estado'       => $dados['estado'],
                'password'     => Hash::make($dados['password']),
                'tipo_usuario' => 'responsavel_ong'
            ]);

            // 2. Cria a ONG vinculada
            Ong::create([
                'usuario_id'   => $usuario->id,
                'nome_ong'     => $dados['nome_ong'],
                'cnpj'         => $dados['cnpj'],
                'descricao'    => $dados['descricao'],
                'area_atuacao' => $dados['area_atuacao'],
                'cep'          => $dados['cep'],
                'cidade'       => $dados['cidade'],
                'estado'       => $dados['estado'],
                'verificada'   => false,
                'status'       => false,
                'aprovacao'    => 'pendente'
            ]);

            DB::commit();
            return redirect('/login/ong')->with('success', 'Cadastro enviado! Aguarde a aprovação do administrador.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erro Cadastro ONG: " . $e->getMessage());
            return back()->withErrors(['erro' => 'Falha técnica ao salvar os dados.'])->withInput();
        }
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/acesso')->with('success', 'Saiu com segurança.');
    }
}