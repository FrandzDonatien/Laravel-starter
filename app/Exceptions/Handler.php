<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = ['current_password', 'password', 'password_confirmation'];

    public function register(): void
    {
        $this->reportable(function (Throwable $e): void {
            // Production : brancher Sentry, Bugsnag, etc.
            // if (app()->isProduction() && app()->bound('sentry')) {
            //     app('sentry')->captureException($e);
            // }
        });
    }

    public function render($request, Throwable $e): mixed
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return $this->renderApi($request, $e);
        }

        return parent::render($request, $e);
    }

    private function renderApi(Request $request, Throwable $e): JsonResponse
    {
        if ($e instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $e->errors(),
            ], 422);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json(['success' => false, 'message' => 'Non authentifié.'], 401);
        }

        if ($e instanceof NotFoundHttpException) {
            return response()->json(['success' => false, 'message' => 'Ressource introuvable.'], 404);
        }

        if ($e instanceof HttpException) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Erreur HTTP',
            ], $e->getStatusCode());
        }

        return response()->json([
            'success' => false,
            'message' => app()->isProduction() ? 'Erreur interne.' : $e->getMessage(),
            'trace'   => app()->isProduction() ? null : $e->getTrace(),
        ], 500);
    }
}
