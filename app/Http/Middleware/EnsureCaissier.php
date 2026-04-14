<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCaissier
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isCaissier()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès réservé aux caissiers.',
            ], 403);
        }

        // Vérifier que l'agence est sélectionnée
        if (!$request->user()->agency_id) {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez sélectionner votre agence avant de continuer.',
            ], 403);
        }

        return $next($request);
    }
}