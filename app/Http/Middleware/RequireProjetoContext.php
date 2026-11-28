<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireProjetoContext
{
    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->bound('current_projeto_id')) {
            return response()->json(['error' => 'Nenhum projeto selecionado'], 403);
        }

        return $next($request);
    }
}
