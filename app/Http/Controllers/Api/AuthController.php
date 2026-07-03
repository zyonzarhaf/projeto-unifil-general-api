<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\AuthMeResource;
use App\Models\Projeto;
use App\Models\Usuario;
use App\Services\JwtAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(protected JwtAuthService $authService) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->email, $request->password);
        $me = (new AuthMeResource($result['user'], null, null))->resolve();

        return response()->json(['data' => array_merge($me, ['token' => $result['token']])]);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json(['message' => 'Logout realizado com sucesso']);
    }

    public function me(Request $request): JsonResponse
    {
        $organizacao = app()->bound('current_organizacao') ? app('current_organizacao') : null;

        $projeto = null;
        $projetoId = app()->bound('current_projeto_id') ? app('current_projeto_id') : null;

        if ($projetoId && $organizacao) {
            $projeto = Projeto::withoutGlobalScopes()
                ->where('id', $projetoId)
                ->where('organizacao_id', $organizacao->id)
                ->first();
        }

        $me = (new AuthMeResource($request->user(), $organizacao, $projeto))->resolve();

        return response()->json(['data' => $me]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $token = $this->authService->refresh($request->user());

        return response()->json([
            'message' => 'Token renovado com sucesso!',
            'token' => $token,
        ]);
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        Password::sendResetLink($request->only('email'));

        return response()->json([
            'message' => 'Se o e-mail estiver cadastrado, você receberá um link para redefinir sua senha.',
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Usuario $user, string $password) {
                $user->update(['password' => $password]);
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return response()->json(['message' => 'Senha redefinida com sucesso.']);
    }
}
