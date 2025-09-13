<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use App\Models\Specialite;
use App\Models\Rendezvous;
use App\Models\Paiement;
use App\Models\Justificatif;
use App\Models\Notification;
use App\Models\MessageIA;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer une spécialité
        $specialite = Specialite::create([
            'nom' => 'Cardiologie',
            'description' => 'Spécialité du cœur et des vaisseaux sanguins',
        ]);

        // Créer un médecin
        $medecin = Utilisateur::create([
            'nom' => 'Dr. Ndiaye',
            'email' => 'medecin@example.com',
            'mot_de_passe' => Hash::make('medecin123'),
            'role' => 'medecin',
        ]);

        // Créer un patient
        $patient = Utilisateur::create([
            'nom' => 'Awa Diop',
            'email' => 'patient@example.com',
            'mot_de_passe' => Hash::make('patient123'),
            'role' => 'patient',
        ]);

        // Créer un rendez-vous
        $rendezvous = Rendezvous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date_heure' => now()->addDays(2),
            'statut' => 'confirmé',
            'mode_paiement' => 'en_ligne',
            'statut_paiement' => 'payé',
            'reference' => uniqid('rdv_'),
        ]);

        // Créer un paiement
        Paiement::create([
            'rendezvous_id' => $rendezvous->id,
            'montant' => 15000,
            'methode' => 'carte',
            'statut' => 'payé',
            'transaction_id' => uniqid('txn_'),
        ]);

        // Créer un justificatif
        Justificatif::create([
            'rendezvous_id' => $rendezvous->id,
            'chemin_fichier' => 'justificatifs/rdv_001.pdf',
            'envoye_email' => false,
        ]);

        // Créer une notification
        Notification::create([
            'user_id' => $patient->id,
            'type' => 'confirmation',
            'message' => 'Votre rendez-vous avec Dr. Ndiaye est confirmé.',
            'lu' => false,
        ]);

        // Créer un message IA
        MessageIA::create([
            'user_id' => $patient->id,
            'question' => 'Quels sont les symptômes d’un problème cardiaque ?',
            'reponse' => 'Les symptômes peuvent inclure douleurs thoraciques, essoufflement, fatigue inhabituelle...',
        ]);
    }
}
