<?php

use App\Http\Middleware\JwtFromCookie;
use App\Http\Middleware\SetImovelRuralContext;
use App\Http\Middleware\SetTenantContext;
use App\Http\Middleware\VerifyJwtCsrfToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prependToGroup('api', JwtFromCookie::class);
        $middleware->appendToGroup('api', VerifyJwtCsrfToken::class);
        $middleware->alias([
            'tenant.context' => SetTenantContext::class,
            'imovel-rural.context' => SetImovelRuralContext::class,
        ]);
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\SubstituteBindings::class,
            prepend: SetImovelRuralContext::class,
        );
        $middleware->prependToPriorityList(
            before: SetImovelRuralContext::class,
            prepend: SetTenantContext::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {})->create();
