<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rendezvous;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function accueil()
    {
        $utilisateur = Auth::user();

        if (!$utilisateur) {
            return redirect()->route('login');
        }

        if ($utilisateur->role === 'medecin') {
            $stats = [
                'confirmés' => Rendezvous::where('medecin_id', $utilisateur->id)->where('statut', 'confirmé')->count(),
                'en_attente' => Rendezvous::where('medecin_id', $utilisateur->id)->where('statut', 'en_attente')->count(),
                'refusés' => Rendezvous::where('medecin_id', $utilisateur->id)->where('statut', 'refusé')->count(),
            ];
            return view('accueil_medecin', compact('utilisateur', 'stats'));
        }

        return view('accueil_patient', compact('utilisateur'));
    }
}
