<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rendezvous;
use App\Http\Controllers\API\RendezvousController;

Route::middleware('auth:sanctum')->group(function () {

    // ✅ Route d'accueil personnalisée
    Route::get('/accueil', function (Request $request) {
        $utilisateur = $request->user();

        if ($utilisateur->role === 'medecin') {
            $stats = [
                'confirmés' => Rendezvous::where('medecin_id', $utilisateur->id)->where('statut', 'confirmé')->count(),
                'en_attente' => Rendezvous::where('medecin_id', $utilisateur->id)->where('statut', 'en_attente')->count(),
                'refusés' => Rendezvous::where('medecin_id', $utilisateur->id)->where('statut', 'refusé')->count(),
            ];

            return response()->json([
                'type' => 'medecin',
                'message' => "Bienvenue Dr. {$utilisateur->name} 👋",
                'role' => $utilisateur->role,
                'stats' => $stats,
                'actions' => [
                    'gerer_patients' => route('rendezvous.index')
                ]
            ]);
        }

        return response()->json([
            'type' => 'patient',
            'message' => "Bienvenue {$utilisateur->name} 👋",
            'role' => $utilisateur->role,
            'actions' => [
                'voir_rendezvous' => route('rendezvous.index')
            ]
        ]);
    });

    // ✅ Routes API REST pour les rendez-vous
    Route::get('/rendezvous', [RendezvousController::class, 'index']);
    Route::post('/rendezvous', [RendezvousController::class, 'store']);
    Route::get('/rendezvous/{id}', [RendezvousController::class, 'show']);
    Route::put('/rendezvous/{id}', [RendezvousController::class, 'update']);
    Route::delete('/rendezvous/{id}', [RendezvousController::class, 'destroy']);

    // ✅ Statistiques API pour les médecins
    Route::get('/rendezvous/statistiques', [RendezvousController::class, 'statistiques']);
});
