<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Rendezvous;

class PaiementController extends Controller
{
    public function payer(Request $request)
    {
        $validated = $request->validate([
            'rendezvous_id' => 'required|exists:rendezvous,id',
            'montant' => 'required|numeric|min:0',
            'methode' => 'required|string',
        ]);

        $rendezvous = Rendezvous::where('id', $validated['rendezvous_id'])
            ->where('patient_id', $request->user()->id)
            ->firstOrFail();

        $paiement = Paiement::create([
            'rendezvous_id' => $rendezvous->id,
            'montant' => $validated['montant'],
            'methode' => $validated['methode'],
            'statut' => 'payé',
            'transaction_id' => uniqid('txn_'),
        ]);

        $rendezvous->update([
            'statut_paiement' => 'payé',
        ]);

        return response()->json([
            'message' => 'Paiement enregistré avec succès',
            'paiement' => $paiement,
        ]);
    }
}
