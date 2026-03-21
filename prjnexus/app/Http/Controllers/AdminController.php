<?php

namespace App\Http\Controllers;

use App\Models\Ong;
use App\Models\Noticia;

class AdminController extends Controller
{
    /**
     * Dashboard do administrador
     */
    public function dashboard()
    {
        $ongsPendentes = Ong::with('usuario')
            ->where('aprovacao', 'pendente')
            ->orderBy('created_at', 'desc')
            ->get();

        $noticiasPendentes = Noticia::where('aprovacao', 'pendente')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('ongsPendentes', 'noticiasPendentes'));
    }

    /**
     * Aprova ONG
     */
    public function aprovarOng($id)
    {
        $ong = Ong::findOrFail($id);

        $ong->update([
            'aprovacao' => 'aprovada',
            'status'    => true
        ]);

        return back()->with('success', 'ONG aprovada com sucesso.');
    }

    /**
     * Rejeita ONG
     */
    public function rejeitarOng($id)
    {
        $ong = Ong::findOrFail($id);

        $ong->update([
            'aprovacao' => 'reprovada', // corrigido: 'rejeitada' não existe no ENUM
            'status'    => false
        ]);

        return back()->with('success', 'ONG rejeitada com sucesso.');
    }

    /**
     * Aprova notícia
     */
    public function aprovarNoticia($id)
    {
        $noticia = Noticia::findOrFail($id);

        $noticia->update([
            'aprovacao' => 'aprovada',
            'status'    => true
        ]);

        return back()->with('success', 'Notícia aprovada com sucesso.');
    }

    /**
     * Rejeita notícia
     */
    public function rejeitarNoticia($id)
    {
        $noticia = Noticia::findOrFail($id);

        $noticia->update([
            'aprovacao' => 'reprovada', // corrigido: 'rejeitada' não existe no ENUM
            'status'    => false
        ]);

        return back()->with('success', 'Notícia rejeitada com sucesso.');
    }
}