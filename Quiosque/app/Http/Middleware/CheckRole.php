<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Precisamos do Auth para saber quem está logado
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Este é o "segurança" das suas rotas.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles (Isso vai receber 'adm', 'dono', etc.)
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Verifica se o usuário está logado E se a 'role' dele
        //    está na lista de permissões que definimos na rota.
        
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) {
            
            // 2. Se não tiver permissão, expulsa ele.
            // (403 é o código para "Acesso Proibido")
            abort(403, 'ACESSO NÃO AUTORIZADO');
        }

        // 3. Se ele tiver permissão, deixe passar.
        return $next($request);
    }
}