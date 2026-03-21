<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificarTipoUsuario
{
    public function handle(Request $request, Closure $next, string $tipo)
    {
        // se não estiver logado, manda para a tela de acesso
        if (!Auth::check()) {
            return redirect('/acesso')->withErrors([
                'erro' => 'Faça login para acessar esta área.'
            ]);
        }

        // se estiver logado mas for do tipo errado, bloqueia
        if (Auth::user()->tipo_usuario !== $tipo) {
            return redirect('/')->withErrors([
                'erro' => 'Você não tem permissão para acessar esta área.'
            ]);
        }

        return $next($request);
    }
}