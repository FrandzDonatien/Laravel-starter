<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends BaseApiController
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    /**
     * POST /api/v1/auth/register
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return $this->created([
            'user'       => new UserResource($result['user']),
            'token'      => $result['token'],
            'token_type' => 'Bearer',
            'expires_in' => config('sanctum.expiration') * 60, // en secondes pour Flutter
        ], 'Compte créé avec succès');
    }

    /**
     * POST /api/v1/auth/login
     * Accepte un nom de device Flutter pour identifier le token
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        if (! $result) {
            return $this->error('Identifiants incorrects', null, 401);
        }

        return $this->success([
            'user'       => new UserResource($result['user']),
            'token'      => $result['token'],
            'token_type' => 'Bearer',
            'expires_in' => config('sanctum.expiration') * 60,
        ], 'Connexion réussie');
    }

    /**
     * POST /api/v1/auth/logout
     * Révoque uniquement le token courant (ce device)
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken();

        return $this->success(null, 'Déconnecté avec succès');
    }

    /**
     * POST /api/v1/auth/logout-all
     * Révoque TOUS les tokens (tous les devices)
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return $this->success(null, 'Déconnecté de tous les appareils');
    }

    /**
     * GET /api/v1/auth/me
     */
    public function me(Request $request): JsonResponse
    {
        return $this->success(new UserResource($request->user()));
    }

    /**
     * POST /api/v1/auth/refresh
     * Révoque l'ancien token et en génère un nouveau
     */
    public function refresh(Request $request): JsonResponse
    {
        $user      = $request->user();
        $deviceName = $request->user()->currentAccessToken()->name;

        $request->user()->currentAccessToken()->delete();

        $token = $user->createToken($deviceName)->plainTextToken;

        return $this->success([
            'user'       => new UserResource($user),
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => config('sanctum.expiration') * 60,
        ], 'Token rafraîchi');
    }

    /**
     * GET /api/v1/auth/devices
     * Liste tous les appareils connectés
     */
    public function devices(Request $request): JsonResponse
    {
        $tokens = $request->user()->tokens->map(fn ($token) => [
            'id'         => $token->id,
            'name'       => $token->name,
            'created_at' => $token->created_at->toISOString(),
            'last_used'  => $token->last_used_at?->toISOString(),
            'current'    => $token->id === $request->user()->currentAccessToken()->id,
        ]);

        return $this->success($tokens, 'Appareils connectés');
    }

    /**
     * DELETE /api/v1/auth/devices/{tokenId}
     * Révoquer un appareil spécifique
     */
    public function revokeDevice(Request $request, int $tokenId): JsonResponse
    {
        $token = $request->user()->tokens()->find($tokenId);

        if (! $token) {
            return $this->notFound('Appareil introuvable');
        }

        $token->delete();

        return $this->success(null, 'Appareil déconnecté');
    }
}
