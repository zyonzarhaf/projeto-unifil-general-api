<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Http\Resources\AuthLoginResource;
use App\Http\Resources\AuthMeResource;
use App\Http\Resources\AuthRegisterResource;
use App\Models\Usuario;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(protected JwtService $jwtService) {}

    public function csrfCookie(): JsonResponse
    {
        $csrfToken = $this->jwtService->generateCsrfToken();
        $token = $this->jwtService->createAnonymousToken($csrfToken);

        return response()->json(['message' => 'CSRF cookie set'])
            ->withCookie($this->createTokenCookie($token))
            ->withCookie($this->createXsrfCookie($csrfToken));
    }

    public function register(AuthRegisterRequest $request): JsonResponse
    {
        $usuario = Usuario::create([
            'nome' => $request->nome,
            'sobrenome' => $request->sobrenome,
            'usuario' => $request->usuario,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return (new AuthRegisterResource($usuario))
            ->response()
            ->setStatusCode(201);
    }

    public function login(AuthLoginRequest $request): JsonResponse
    {
        $usuario = Usuario::where('email', $request->email)->first();

        if (! $usuario || ! Hash::check($request->password, $usuario->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $this->jwtService->blacklistCurrentToken();

        $isSpa = $request->cookie('XSRF-TOKEN') !== null;
        $csrfToken = $isSpa ? $this->jwtService->generateCsrfToken() : null;

        $claims = $csrfToken ? ['csrf_token' => $csrfToken] : [];
        $token = $this->jwtService->createTokenWithClaims($usuario, $claims);

        $response = (new AuthLoginResource($usuario, $isSpa ? null : $token))
            ->response();

        if ($isSpa) {
            $response->withCookie($this->createTokenCookie($token))
                ->withCookie($this->createXsrfCookie($csrfToken));
        }

        return $response;
    }

    public function logout(): JsonResponse
    {
        $this->jwtService->blacklistCurrentToken();

        return response()->json(['message' => 'Logout realizado com sucesso'])
            ->withCookie(cookie()->forget('token'))
            ->withCookie(cookie()->forget('XSRF-TOKEN'));
    }

    public function me(Request $request): JsonResponse
    {
        $usuario = $request->user();
        $tenantId = $this->jwtService->getClaim('tenant_id');

        $selectedTenant = $tenantId
            ? $usuario->tenants()
                ->where('tenant_id', $tenantId)
                ->first()
            : null;

        return (new AuthMeResource($usuario, $selectedTenant))
            ->response();
    }

    public function refresh(Request $request): JsonResponse
    {
        $usuario = $request->user();

        $isSpa = $this->jwtService->getClaim('csrf_token') !== null;

        $this->jwtService->blacklistCurrentToken();

        $csrfToken = $isSpa ? $this->jwtService->generateCsrfToken() : null;

        $claims = $csrfToken ? ['csrf_token' => $csrfToken] : [];
        $token = $this->jwtService->createTokenWithClaims($usuario, $claims);

        $response = response()->json([
            'message' => 'Token renovado com sucesso!',
            'token' => $isSpa ? null : $token,
        ]);

        if ($isSpa) {
            $response->withCookie($this->createTokenCookie($token))
                ->withCookie($this->createXsrfCookie($csrfToken));
        }

        return $response;
    }

    protected function createTokenCookie(
        string $token
    ): \Symfony\Component\HttpFoundation\Cookie {
        $secure = filter_var(config('session.secure'), FILTER_VALIDATE_BOOLEAN);

        return cookie(
            'token', $token, 60, '/', config('session.domain'), $secure, true, false, 'Lax'
        );
    }

    protected function createXsrfCookie(
        string $csrfToken
    ): \Symfony\Component\HttpFoundation\Cookie {
        $secure = filter_var(config('session.secure'), FILTER_VALIDATE_BOOLEAN);

        return cookie(
            'XSRF-TOKEN', $csrfToken, 60, '/', config('session.domain'), $secure, false, false, 'Lax'
        );
    }
}
