<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Ong;
use App\Models\DoacaoFinanceira;
use App\Models\DoacaoFisica;
use App\Models\Noticia; 
use Illuminate\Support\Facades\Auth;

class PaginaController extends Controller
{
    public function home()
    {
        // Contadores para as estatísticas do topo
        $totalOngs = Ong::where('aprovacao', 'aprovada')->count();
        $totalUsuarios = Usuario::count();
        $totalDoacoesFinanceiras = DoacaoFinanceira::where('status', 'confirmada')->sum('valor');
        $totalItensDoacoes = DoacaoFisica::count();

        // Lista de ONGs em destaque
        $ongs = Ong::where('aprovacao', 'aprovada')
            ->where('status', true)
            ->latest()
            ->take(6)
            ->get();

        /** * BUSCA DE NOTÍCIAS PARA O FEED
         * Usando 'aprovacao' para seguir o padrão das ONGs e evitar erro de coluna
         */
        $noticias = Noticia::where('aprovacao', 'aprovada') 
            ->latest()
            ->get();

        $tipoUsuario = null;

        if (Auth::check()) {
            $tipoUsuario = Auth::user()->tipo_usuario;
        }

        // RETORNO CORRIGIDO: de 'noticia' para 'noticias'
        return view('home', compact(
            'totalOngs',
            'totalUsuarios',
            'totalDoacoesFinanceiras',
            'totalItensDoacoes',
            'ongs',
            'noticias', 
            'tipoUsuario'
        ));
    }

    public function perfilUsuario($id)
    {
        $usuario = Usuario::with([
            'doacoesFisicas',
            'doacoesFinanceiras',
            'avaliacoes',
            'ongsFavoritas'
        ])->findOrFail($id);

        return view('perfil.usuario', compact('usuario'));
    }

    public function perfilOng($id)
    {
        $ong = Ong::with([
            'noticias',
            'avaliacoes',
            'selos',
            'doacoesFisicas',
            'doacoesFinanceiras'
        ])->findOrFail($id);

        return view('perfil.ong', compact('ong'));
    }
}