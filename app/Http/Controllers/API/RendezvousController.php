<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rendezvous;
use Carbon\Carbon;

class RendezvousController extends Controller
{
    public function index()
    {
        $rendezvous = Rendezvous::where('patient_id', Auth::id())
            ->orWhere('medecin_id', Auth::id())
            ->with(['medecin', 'patient'])
            ->get();

        return response()->json($rendezvous);
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'heure' => 'required',
            'motif' => 'required|string',
            'medecin_id' => 'required|exists:utilisateurs,id',
        ]);

        $datetime = Carbon::parse($request->date . ' ' . $request->heure);

        $rdv = Rendezvous::create([
            'date_heure' => $datetime,
            'motif' => $request->motif,
            'medecin_id' => $request->medecin_id,
            'patient_id' => Auth::id(),
            'statut' => 'en_attente',
            'statut_paiement' => 'en_attente',
            'reference' => uniqid('rdv_'),
        ]);

        return response()->json($rdv, 201);
    }

    public function show($id)
    {
        $rdv = Rendezvous::with(['medecin', 'patient'])
            ->where('id', $id)
            ->where(function ($query) {
                $query->where('patient_id', Auth::id())
                    ->orWhere('medecin_id', Auth::id());
            })
            ->firstOrFail();

        return response()->json($rdv);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'heure' => 'required',
            'motif' => 'required|string',
        ]);

        $rdv = Rendezvous::where('patient_id', Auth::id())->findOrFail($id);
        $datetime = Carbon::parse($request->date . ' ' . $request->heure);

        $rdv->update([
            'date_heure' => $datetime,
            'motif' => $request->motif,
        ]);

        return response()->json($rdv);
    }

    public function destroy($id)
    {
        $rdv = Rendezvous::where('patient_id', Auth::id())->findOrFail($id);
        $rdv->delete();

        return response()->json(['message' => 'Rendez-vous supprimé']);
    }

    public function statistiques()
    {
        $user = Auth::user();

        if ($user->role !== 'medecin') {
            return response()->json([
                'error' => 'Accès réservé aux médecins.'
            ], 403);
        }

        $stats = [
            'confirmés' => Rendezvous::where('medecin_id', $user->id)->where('statut', 'confirmé')->count(),
            'en_attente' => Rendezvous::where('medecin_id', $user->id)->where('statut', 'en_attente')->count(),
            'refusés' => Rendezvous::where('medecin_id', $user->id)->where('statut', 'refusé')->count(),
        ];

        return response()->json([
            'medecin' => $user->name,
            'statistiques' => $stats,
            'total' => array_sum($stats),
            'date_export' => now()->format('d/m/Y H:i')
        ]);
    }


}
