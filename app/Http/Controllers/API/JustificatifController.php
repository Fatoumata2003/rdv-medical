<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Justificatif;
use App\Models\Rendezvous;

class JustificatifController extends Controller
{
    public function ajouter(Request $request)
    {
        $validated = $request->validate([
            'rendezvous_id' => 'required|exists:rendezvous,id',
            'chemin_fichier' => 'required|string',
        ]);

        $rendezvous = Rendezvous::where('id', $validated['rendezvous_id'])
            ->where('patient_id', $request->user()->id)
            ->firstOrFail();

        $justificatif = Justificatif::create([
            'rendezvous_id' => $rendezvous->id,
            'chemin_fichier' => $validated['chemin_fichier'],
            'envoye_email' => false,
        ]);

        return response()->json([
            'message' => 'Justificatif enregistré',
            'justificatif' => $justificatif,
        ]);
    }
}
