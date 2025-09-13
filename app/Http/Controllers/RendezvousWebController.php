<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rendezvous;
use App\Models\Utilisateur;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class RendezvousWebController extends Controller
{
    public function index()
    {
        $rendezvous = Rendezvous::with(['medecin', 'patient'])
            ->where(function ($query) {
                $query->where('patient_id', Auth::id())
                    ->orWhere('medecin_id', Auth::id());
            })
            ->get();

        return view('rendezvous.index', compact('rendezvous'));
    }

    public function create()
    {
        $medecins = Utilisateur::where('role', 'medecin')->get();
        return view('rendezvous.create', compact('medecins'));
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

        Rendezvous::create([
            'date_heure' => $datetime,
            'motif' => $request->motif,
            'medecin_id' => $request->medecin_id,
            'patient_id' => Auth::id(),
            'statut' => 'en_attente',
            'statut_paiement' => 'en_attente',
            'reference' => uniqid('rdv_'),
        ]);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous enregistré avec succès.');
    }

    public function edit($id)
    {
        $rendezvous = Rendezvous::where('patient_id', Auth::id())->findOrFail($id);
        return view('rendezvous.edit', compact('rendezvous'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'heure' => 'required',
            'motif' => 'required|string',
        ]);

        $rendezvous = Rendezvous::where('patient_id', Auth::id())->findOrFail($id);
        $datetime = Carbon::parse($request->date . ' ' . $request->heure);

        $rendezvous->update([
            'date_heure' => $datetime,
            'motif' => $request->motif,
        ]);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous modifié avec succès.');
    }

    public function destroy($id)
    {
        $rendezvous = Rendezvous::where('patient_id', Auth::id())->findOrFail($id);
        $rendezvous->delete();

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous supprimé avec succès.');
    }

    public function valider($id)
    {
        $rendezvous = Rendezvous::where('medecin_id', Auth::id())->findOrFail($id);
        $rendezvous->update(['statut' => 'confirmé']);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous validé.');
    }

    public function refuser($id)
    {
        $rendezvous = Rendezvous::where('medecin_id', Auth::id())->findOrFail($id);
        $rendezvous->update(['statut' => 'refusé']);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous refusé.');
    }

    public function statistiques()
    {
        $medecinId = Auth::id();

        $confirmes = Rendezvous::where('medecin_id', $medecinId)->where('statut', 'confirmé')->count();
        $attentes  = Rendezvous::where('medecin_id', $medecinId)->where('statut', 'en_attente')->count();
        $refuses   = Rendezvous::where('medecin_id', $medecinId)->where('statut', 'refusé')->count();

        return view('rendezvous.statistiques', compact('confirmes', 'attentes', 'refuses'));
    }

    public function exportPdf()
    {
        $rendezvous = Rendezvous::with(['medecin', 'patient'])
            ->where(function ($query) {
                $query->where('patient_id', Auth::id())
                    ->orWhere('medecin_id', Auth::id());
            })
            ->get();

        $pdf = Pdf::loadView('rendezvous.pdf', compact('rendezvous'));
        return $pdf->download('mes_rendezvous.pdf');
    }
}
