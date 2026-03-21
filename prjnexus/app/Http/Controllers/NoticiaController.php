<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticiaController extends Controller
{
    // Método que carrega o feed (URL: /noticias)
    // Alterado de index() para feed() para bater com a sua Route
    public function feed()
    {
        $noticias = Noticia::where('aprovacao', 'aprovada')
            ->latest()
            ->paginate(10); // Ótima escolha para economizar RAM no seu PC

        return view('noticias.feed', compact('noticias'));
    }

    // Método que a ONG usa para salvar
    public function store(Request $request)
    {
        $usuario = Auth::user();

        // Validação de segurança para garantir que é um responsável de ONG
        if (!$usuario || $usuario->tipo_usuario !== 'responsavel_ong') {
            return back()->withErrors(['erro' => 'Acesso negado. Você precisa ser um responsável de ONG.']);
        }

        // Tenta buscar a ONG vinculada ao usuário
        $ong = $usuario->ong; 

        if (!$ong) {
            return back()->withErrors(['erro' => 'Usuário não possui uma ONG vinculada.']);
        }

        // Validação dos dados vindos do formulário
        $dados = $request->validate([
            'titulo'   => 'required|string|max:255',
            'resumo'   => 'nullable|string|max:255',
            'conteudo' => 'required|string',
            'tipo'     => 'required|in:normal,emergencia',
        ]);

        // Criação da notícia no banco
        Noticia::create([
            'titulo'    => $dados['titulo'],
            'resumo'    => $dados['resumo'],
            'conteudo'  => $dados['conteudo'],
            'tipo'      => $dados['tipo'],
            'ong_id'    => $ong->id,
            'aprovacao' => 'pendente', // Por padrão, entra para revisão
            'views'     => 0
        ]);

        return back()->with('success', 'Notícia enviada para aprovação com sucesso!');
    }
}