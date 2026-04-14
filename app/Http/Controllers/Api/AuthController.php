<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\SelectAgencyRequest;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Connexion du caissier
     * POST /api/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        // Rechercher l'utilisateur par matricule
        $user = \App\Models\User::where('matricule', $request->matricule)
                                ->where('is_active', true)
                                ->first();

        // Vérifier le mot de passe
        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Matricule ou mot de passe incorrect.',
            ], 401);
        }

        // Supprimer les anciens tokens (un seul token actif à la fois)
        $user->tokens()->delete();

        // Créer le token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // Charger les villes et agences pour la sélection
        $cities = City::with('agencies:id,city_id,name')
                      ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie.',
            'token'   => $token,
            'user'    => [
                'id'        => $user->id,
                'name'      => $user->name,
                'matricule' => $user->matricule,
                'role'      => $user->role,
            ],
            'cities'  => $cities,
        ], 200);
    }

    /**
     * Sélection de l'agence après connexion
     * POST /api/select-agency
     */
    public function selectAgency(SelectAgencyRequest $request): JsonResponse
    {
        $user = $request->user();

        // Vérifier que l'agence est bien active
        $agency = \App\Models\Agency::with('city')
                                    ->where('id', $request->agency_id)
                                    ->where('is_active', true)
                                    ->first();

        if (!$agency) {
            return response()->json([
                'success' => false,
                'message' => 'Cette agence est inactive ou introuvable.',
            ], 404);
        }

        // Mettre à jour l'agence du caissier
        $user->update(['agency_id' => $request->agency_id]);

        return response()->json([
            'success' => true,
            'message' => 'Agence sélectionnée avec succès.',
            'agency'  => [
                'id'   => $agency->id,
                'name' => $agency->name,
                'city' => $agency->city->name,
            ],
        ], 200);
    }

    /**
     * Profil du caissier connecté
     * GET /api/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('agency.city');

        return response()->json([
            'success' => true,
            'user'    => [
                'id'        => $user->id,
                'name'      => $user->name,
                'matricule' => $user->matricule,
                'email'     => $user->email,
                'role'      => $user->role,
                'agency'    => $user->agency ? [
                    'id'   => $user->agency->id,
                    'name' => $user->agency->name,
                    'city' => $user->agency->city->name,
                ] : null,
            ],
        ]);
    }

    /**
     * Déconnexion
     * POST /api/logout
     */
    public function logout(Request $request): JsonResponse
    {
        // Supprimer le token actuel
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.',
        ]);
    }

    /**
     * Changer le mot de passe
     * POST /api/change-password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $request->user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Le mot de passe actuel est incorrect.',
            ], 422);
        }

        $user->update(['password' => bcrypt($request->new_password)]);

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe modifié avec succès.',
        ]);
    }
}