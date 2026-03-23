<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponsable
{
    protected function apiSuccess(mixed $data = null, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $status);
    }

    protected function apiError(string $message, mixed $errors = null, int $status = 400): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }

    protected function apiCreated(mixed $data = null, string $message = 'Créé'): JsonResponse
    {
        return $this->apiSuccess($data, $message, 201);
    }
}
