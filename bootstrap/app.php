<?php

use App\Http\Middleware\JwtFromCookie;
use App\Http\Middleware\RequireOrganizacaoContext;
use App\Http\Middleware\RequireProjetoContext;
use App\Http\Middleware\ResolveOrganizacaoContext;
use App\Http\Middleware\ResolveProjetoContext;
use App\Http\Middleware\VerifyJwtCsrfToken;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // POST /api/broadcasting/auth: canal do canvas exige organização e projeto na sessão
    ->withBroadcasting(__DIR__.'/../routes/channels.php', [
        'prefix' => 'api',
        'middleware' => ['api', 'auth:api', 'resolve.organizacao', 'resolve.projeto', 'require.organizacao', 'require.projeto'],
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => null);
        $middleware->prependToGroup('api', JwtFromCookie::class);
        $middleware->appendToGroup('api', AddQueuedCookiesToResponse::class);
        $middleware->appendToGroup('api', VerifyJwtCsrfToken::class);
        $middleware->alias([
            'resolve.organizacao' => ResolveOrganizacaoContext::class,
            'resolve.projeto' => ResolveProjetoContext::class,
            'require.organizacao' => RequireOrganizacaoContext::class,
            'require.projeto' => RequireProjetoContext::class,
        ]);
        $middleware->prependToPriorityList(
            before: SubstituteBindings::class,
            prepend: ResolveProjetoContext::class,
        );
        $middleware->prependToPriorityList(
            before: ResolveProjetoContext::class,
            prepend: ResolveOrganizacaoContext::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        });
    })->create();
