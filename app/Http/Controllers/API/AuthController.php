<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Utilisateur;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 📝 Inscription
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:utilisateurs,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:patient,medecin,admin',
        ]);

        $user = Utilisateur::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inscription réussie',
            'utilisateur' => $user,
            'role' => $user->role,
            'token' => $token,
        ], 201);
    }

    // 🔐 Connexion
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Identifiants invalides',
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'utilisateur' => $user,
            'role' => $user->role,
            'token' => $token,
        ]);
    }

    // 🚪 Déconnexion
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Déconnecté avec succès',
        ]);
    }

    // 👤 Profil connecté
    public function me(Request $request)
    {
        return response()->json([
            'utilisateur' => $request->user(),
            'role' => $request->user()->role,
        ]);
    }
}
