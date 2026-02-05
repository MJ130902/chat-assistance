<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Psychologue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Administrateur;


class AuthController extends Controller
{
    // ═══════════════════════════════════════
    // UTILISATEUR
    // ═══════════════════════════════════════

    public function registerUtilisateur(Request $request)
    {
        $request->validate([
            'pseudo' => 'required|string|unique:utilisateurs,pseudo|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $utilisateur = Utilisateur::create([
            'pseudo' => $request->pseudo,
            'password' => $request->password, // hashé automatiquement
            'dateCreation' => now(),
        ]);

        // Créer un token Sanctum
        $token = $utilisateur->createToken('utilisateur-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Compte créé avec succès !',
            'utilisateur' => $utilisateur,
            'token' => $token,
        ], 201);
    }

    public function loginUtilisateur(Request $request)
    {
        $request->validate([
            'pseudo' => 'required|string',
            'password' => 'required|string',
        ]);

        $utilisateur = Utilisateur::where('pseudo', $request->pseudo)->first();

        if (!$utilisateur || !Hash::check($request->password, $utilisateur->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants utilisateur incorrects.'
            ], 401);
        }

        $token = $utilisateur->createToken('utilisateur-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'utilisateur' => $utilisateur,
            'token' => $token,
        ]);
    }

    public function getProfile(Request $request)
    {
        $user = $request->user(); // récupère l'utilisateur via Sanctum
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        $request->validate([
            'pseudo' => 'sometimes|string|max:255|unique:utilisateurs,pseudo,' . $user->idUtilisateur . ',idUtilisateur',
            'password' => 'sometimes|string|min:6|confirmed',
        ]);

        if ($request->has('pseudo')) $user->pseudo = $request->pseudo;
        if ($request->has('password')) $user->password = $request->password;

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil mis à jour avec succès',
            'data' => $user
        ]);
    }

    // ═══════════════════════════════════════
    // PSYCHOLOGUE
    // ═══════════════════════════════════════

    public function loginPsychologueApi(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $psychologue = Psychologue::where('email', $request->email)->first();

        if (!$psychologue || !Hash::check($request->password, $psychologue->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants psychologue incorrects.'
            ], 401);
        }

        // Création du token Sanctum
        $token = $psychologue->createToken('psychologue-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'psychologue' => $psychologue
        ]);
    }

    // LOGOUT PSYCHOLOGUE (API)
    public function logoutPsychologueApi(Request $request)
    {
        $psychologue = $request->user('psychologue'); // récupère l’utilisateur via Sanctum
        if ($psychologue) {
            $psychologue->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }

    // ═══════════════════════════════════════
    // ADMINISTRATEUR
    // ═══════════════════════════════════════

      public function loginAdminApi(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Administrateur::where('login', $request->login)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants administrateur incorrects.'
            ], 401);
        }

        // Créer token Sanctum
        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion Admin réussie',
            'admin' => $admin,
            'token' => $token,
        ]);
    }

    // LOGOUT ADMIN
    public function logoutApi(Request $request)
    {
        $admin = $request->user('admin');
        if ($admin) {
            $admin->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }
}