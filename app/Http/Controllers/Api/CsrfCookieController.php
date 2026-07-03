<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Auth\AnonymousSubject;
use App\Services\Auth\SpaTokenDelivery;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;

class CsrfCookieController extends Controller
{
    public function __invoke(JwtService $jwtService): JsonResponse
    {
        $delivery = new SpaTokenDelivery;
        $claims = $delivery->prepare();
        $token = $jwtService->createToken(new AnonymousSubject, $claims);
        $delivery->deliver($token);

        return response()->json(['message' => 'CSRF cookie set']);
    }
}
