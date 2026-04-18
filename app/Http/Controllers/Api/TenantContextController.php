<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TenantContextSwitchRequest;
use App\Http\Resources\TenantContextSwitchResource;
use App\Http\Resources\TenantResource;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantContextController extends Controller
{
    public function __construct(protected JwtService $jwtService) {}

    public function index(Request $request): JsonResponse
    {
        $tenants = $request->user()->tenants()->get();

        return TenantResource::collection($tenants)->response();
    }

    public function switch(TenantContextSwitchRequest $request): JsonResponse
    {
        $usuario = $request->user();

        $tenant = $usuario->tenants()->where('tenant_id', $request->tenant_id)->first();

        if (! $tenant) {
            return response()->json(['error' => 'Sem acesso a este tenant'], 403);
        }

        $isSpa = $this->jwtService->getClaim('csrf_token') !== null;

        $this->jwtService->blacklistCurrentToken();

        $csrfToken = $isSpa ? $this->jwtService->generateCsrfToken() : null;

        $claims = ['tenant_id' => $tenant->id];
        if ($csrfToken) {
            $claims['csrf_token'] = $csrfToken;
        }

        $token = $this->jwtService->createTokenWithClaims($usuario, $claims);

        $response = (new TenantContextSwitchResource($tenant, $isSpa ? null : $token))
            ->response();

        if ($isSpa) {
            $secure = filter_var(config('session.secure'), FILTER_VALIDATE_BOOLEAN);
            $response
                ->withCookie(cookie(
                    'token', $token, 60, '/', config('session.domain'), $secure, true, false, 'Lax'
                ))
                ->withCookie(cookie(
                    'XSRF-TOKEN', $csrfToken, 60, '/',
                    config('session.domain'), $secure, false, false, 'Lax'
                ));
        }

        return $response;
    }
}
