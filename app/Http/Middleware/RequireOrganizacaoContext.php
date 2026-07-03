<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireOrganizacaoContext
{
    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->hasRole('super-admin')) {
            return $next($request);
        }

        if (! app()->bound('current_organizacao_id')) {
            return response()->json(['error' => 'No organization selected'], 403);
        }

        return $next($request);
    }
}
