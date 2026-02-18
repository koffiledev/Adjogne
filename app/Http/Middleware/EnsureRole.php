<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Vérifie que l'utilisateur a l'un des rôles autorisés.
     * Usage: ->middleware('role:admin,manager')
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Non authentifié.'], 401);
        }

        $allowed = array_map('trim', explode(',', $roles));
        $userRole = $user->role ?? 'membre';

        if (!in_array($userRole, $allowed, true)) {
            return response()->json([
                'message' => 'Vous n\'avez pas les droits nécessaires pour cette action.',
            ], 403);
        }

        return $next($request);
    }
}
