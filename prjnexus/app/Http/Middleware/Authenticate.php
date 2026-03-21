<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Redireciona para /acesso com mensagem de erro
     * quando um visitante tenta acessar rota protegida.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Query param é mais confiável que flash() dentro de redirectTo()
        // pois este método só retorna uma string, sem controle sobre a resposta
        return route('acesso', ['bloqueado' => 1]);
    }
}