<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Non authentifié.'], 401);
            }
            return redirect()->route('login');
        }

        $allowed = array_map(fn ($r) => UserRole::from($r), $roles);

        if (! in_array($user->role, $allowed)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Accès interdit.'], 403);
            }
            abort(403, 'Accès interdit.');
        }

        return $next($request);
    }
}
